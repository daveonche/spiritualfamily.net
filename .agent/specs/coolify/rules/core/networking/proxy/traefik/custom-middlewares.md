# Core › Networking › Proxy › Traefik › Custom middlewares

Source: coollabsio/coolify-docs `content/docs/core/networking/proxy/traefik/custom-middlewares.mdx` @ main `7494fb3b`.

## Scope

- Traefik middleware changes a request before it reaches a resource: rate limits, response headers, IP allow lists, redirects, external authentication.

## Prefer dynamic configuration over manual labels

- Choosing **Managed manually (edit labels yourself)** stops Coolify regenerating application labels — you become responsible for every router, middleware, service, and certificate label. Use dynamic configuration with a small reference label when it can meet the requirement.

## Define reusable middleware (file-based)

- **Servers > server > Proxy > Dynamic Configurations** → **Add** → e.g. `shared-middlewares.yaml`; combine multiple definitions in one file.
- Rate limiting: `http.middlewares.app-rate-limit.rateLimit` → `average: 100`, `period: 1m`, `burst: 50`.
- Security headers: `headers` → `contentTypeNosniff: true`, `frameDeny: true`, `stsSeconds: 31536000`, `stsIncludeSubdomains: true`.
- IP allow list: `ipAllowList.sourceRange: ['192.168.1.0/24', '10.0.0.0/8']`.
- The `@file` suffix identifies middleware loaded from Traefik's file provider.

## Attach — standard application

- **General > Container labels** → **Managed manually** → append middleware names to the existing HTTPS router label:
  - `traefik.http.routers.https-0-<resource-id>.middlewares=gzip-no-media` → `gzip-no-media,app-rate-limit@file,security-headers@file`
- Keep every existing middleware name. Save + redeploy.
- `gzip-no-media` is the compression middleware that Coolify adds when **Gzip compression** is enabled. It does not compress video, audio, images, PDF, and archive files, so `Accept-Ranges` stays and video seeking works. Since Coolify v4.7.7, generated labels use `gzip-no-media`; a resource deployed by an older version uses the new middleware after its next redeploy.
- If the route breaks: **Reset to defaults**, set **Label management** back to **Managed by Coolify (auto-generated)**, redeploy before trying again.

## Attach — Docker Compose or service

- Add the Coolify shorthand to the service receiving the domain: `coolify.traefik.middlewares=app-rate-limit@file,security-headers@file`; Coolify adds the named middleware while generating the router. Save + redeploy.
- Labels alternative: `traefik.http.middlewares.app-rate-limit.ratelimit.average=100` / `.period=1m` / `.burst=50` + `coolify.traefik.middlewares=app-rate-limit`.
- File-based when several resources share the middleware; labels when it belongs to one Compose service.
- WARNING: Coolify attaches EVERY middleware a `traefik.http.middlewares.<name>.*` label of the service defines to all routers it generates for that service — the `coolify.traefik.middlewares` line is optional for label-defined middleware (needed only for `@file` middleware the service does not define). A middleware that must apply to some requests only needs your own router (next section).

## Use your own routers in Docker Compose

- Add your own routers to a Compose service to protect one path or hostname with a different middleware; Coolify still generates its own routers, so two routers can match the same request.
- Generated routers: one HTTPS + one HTTP per **Domains** URL, named `https-<n>-<resource-uuid>-<service>` / `http-<n>-<resource-uuid>-<service>`, rule `Host(`example.com`) && PathPrefix(`/`)`; they receive every label-defined middleware of the service.
- Priority: with no `priority` set, it is the rule length — the generated router's rule is usually longer, so it wins the request. Consequences: a middleware attached to your router also applies to the generated routers (an IP allow list for `/admin` blocks the whole domain), and when the generated router wins, your router's middleware chain does not run.
- Setups: middleware for one path/hostname only → define it in a dynamic configuration file, attach as `<name>@file` on your router, and set `priority` above every generated rule length (e.g. `100`); your router must be the only router for a hostname → remove that hostname from **Domains** and set `entrypoints`, `tls`, `tls.certresolver`, and `service` yourself; same middleware on all generated routers → define with labels, no attach needed.
- Example (only one IP may open `/admin` on `https://example.com`; **Domains** contains `https://example.com`): dynamic config `http.middlewares.admin-allow.ipAllowList.sourceRange: ['203.0.113.10/32']`; service labels `traefik.http.routers.app-admin.rule=Host(`example.com`) && PathPrefix(`/admin`)`, `.entrypoints=https`, `.tls=true`, `.tls.certresolver=letsencrypt`, `.priority=100`, `.middlewares=admin-allow@file`. With `priority=100`, `/admin` goes to `app-admin` and the allow list runs; the generated router serves everything else without it.
- Inspect the middleware chain per router after deploy: `docker inspect <container-name> --format '{{json .Config.Labels}}' | jq 'with_entries(select(.key | endswith(".middlewares")))'`.

## Redirects — www / non-www

- Standard applications: built-in **www redirect** on **Domains** (add both hostnames, keep labels managed by Coolify): **No redirect** (both available) / **Redirect to www** / **Redirect to non-www**. Save + redeploy if the running container lacks regenerated labels; both hostnames need DNS records pointing at the server.
- Compose: add both domains + redirect middleware labels on the receiving service:
  - to www: `redirectregex.regex=^(http|https)://(?:www\.)?(.+)`, `redirectregex.replacement=${1}://www.${2}`, `redirectregex.permanent=true`, `coolify.traefik.middlewares=example-redirect`
  - to non-www: `regex=^(http|https)://www\.(.+)`, `replacement=${1}://${2}`
- Assumes **Escape special characters in labels?** enabled; otherwise write each `$` as `$$` yourself.

## Redirects — one domain to another

- Dynamic middleware preserving the path: `redirectRegex` → `regex: '^https?://source\.example\.com/(.*)'`, `replacement: 'https://target.example.com/${1}'`, `permanent: true`.
- Configure `https://source.example.com` as a domain on the resource so Traefik creates the source router + certificate; attach `move-domain@file` via the appropriate method.
- Use `permanent: false` while testing — browsers and search engines can cache permanent redirects.

## Troubleshoot

- Traefik cannot find the middleware → name + provider suffix must match exactly (`@file` for file-provider); inspect **Proxy > Logs** for missing-middleware/YAML errors.
- Defined but does not change requests → confirm it is attached to the expected router; defining `@file` middleware without a router processes no traffic. If the middleware is on one of your own routers, Traefik can send the request to a generated router — set `priority` on your router.
- A middleware for one router blocks the full domain → Coolify adds each label-defined middleware of a Compose service to all routers it generates; an IP allow list for one path then applies to the full domain (`403 Forbidden`). Define it in a dynamic configuration file, attach as `<name>@file`, and set `priority` on your router.
- Existing middleware stops working → keep existing names (e.g. `gzip-no-media`); append instead of replacing the complete value.
- Label with dollar signs invalid → with escaping enabled enter each `$` once (Coolify writes `$$` in the deployable file; `docker inspect` should show `${1}://${2}`); with escaping disabled write `$$` yourself.
