# Core › Networking › Proxy › Traefik › Protect with Authentik

Source: coollabsio/coolify-docs `content/docs/core/networking/proxy/traefik/protect-services-with-authentik.mdx` @ main `7494fb3b`.

## How it works

- Traefik's `forwardAuth` middleware sends each request to an Authentik outpost before it reaches the application; Authentik handles sign-in and returns identity headers to Traefik after successful authentication.
- This guide uses the embedded outpost of the Authentik service on the same Coolify server as the protected resource — it runs in the `authentik-server` container on port `9000`.

## Configure Authentik

- Deploy the Authentik service and give it a domain, e.g. `https://auth.example.com`. Then in the Authentik admin interface:
  1. Create an application with a **Proxy Provider** — **Forward auth (single application)**: **External host** = the protected application URL (e.g. `https://app.example.com`), one provider per application; or **Forward auth (domain level)**: **Authentication URL** = the Authentik URL + **Cookie domain** = the parent domain (e.g. `example.com`), one provider protects all subdomains.
  2. **Applications > Outposts** > edit **authentik Embedded Outpost** > add the application to **Selected Applications** — skipping this shows a white **Not Found** page on the protected domain.
  3. In the same outpost, **Advanced settings**: `authentik_host` must be the full public Authentik URL, e.g. `https://auth.example.com/`.

## Find the Authentik hostname

- Traefik must send the forward-auth request to Authentik on the internal Docker network — do not use the public Authentik URL.
- Coolify names the container `authentik-server-<service-uuid>`; `<service-uuid>` is the UUID of the Authentik service (in the service page URL), or run `docker ps --filter name=authentik-server` on the server.
- Coolify connects the proxy to the network of the Authentik service, so Traefik can reach this container — the protected resource does NOT have to share a network with Authentik.

## Create the middleware

- **Servers > your server > Proxy > Dynamic Configurations** → `authentik-forward-auth.yaml` (replace `<service-uuid>` with your Authentik service's UUID):

```yaml
http:
  middlewares:
    authentik-forward-auth:
      forwardAuth:
        address: 'http://authentik-server-<service-uuid>:9000/outpost.goauthentik.io/auth/traefik'
        trustForwardHeader: true
        authResponseHeaders:
          - X-authentik-username
          - X-authentik-groups
          - X-authentik-entitlements
          - X-authentik-email
          - X-authentik-name
          - X-authentik-uid
          - X-authentik-jwt
          - X-authentik-meta-jwks
          - X-authentik-meta-outpost
          - X-authentik-meta-provider
          - X-authentik-meta-app
          - X-authentik-meta-version
```

### Route the outpost paths (single application mode)

- In single application mode, Authentik sends the browser to `/outpost.goauthentik.io/` on the protected application's domain to complete sign-in — Traefik must send these paths to Authentik, not the application. Add a router + service per protected domain to the same file:

```yaml
http:
  routers:
    app-authentik-outpost:
      rule: 'Host(`app.example.com`) && PathPrefix(`/outpost.goauthentik.io/`)'
      entryPoints:
        - https
      priority: 1000
      service: authentik-outpost
      tls:
        certResolver: letsencrypt
  services:
    authentik-outpost:
      loadBalancer:
        servers:
          - url: 'http://authentik-server-<service-uuid>:9000/outpost.goauthentik.io'
```

- Replace `app.example.com` with the protected domain; one router per protected domain, all can share the `authentik-outpost` service.
- Domain level mode needs no outpost routers — sign-in happens on the Authentik domain, which Coolify already routes to the `authentik-server` container.

## Attach the middleware

- Standard application: **General > Container labels** → **Label management** → **Managed manually (edit labels yourself)** → append to the existing HTTPS router:
  - `traefik.http.routers.https-0-<resource-id>.middlewares=gzip-no-media` → `gzip-no-media,authentik-forward-auth@file`
  - Save and redeploy.
- Docker Compose or service: add the Coolify shorthand to the service receiving the domain: `coolify.traefik.middlewares=authentik-forward-auth@file`. Save and redeploy.
- A label such as `traefik.http.middlewares.authentik-forward-auth@file` without a value does NOT attach the middleware to a router.

## Verify

- Open the protected domain in a private browser window: Traefik redirects to Authentik, then returns to the application after sign-in.

## Troubleshoot

- White **Not Found** page on the protected domain → the embedded outpost has no provider for this domain: add the application to **authentik Embedded Outpost** (**Applications > Outposts**); also confirm a single-application provider's **External host** is the exact protected URL with `https://`.
- Gateway error / 500 → Traefik cannot reach the middleware address: use the container name `authentik-server-<service-uuid>` and port `9000`, not the public Authentik URL; inspect Authentik logs and **Proxy > Logs** for connection errors.
- No redirect to Authentik → confirm `authentik-forward-auth@file` is attached to the resource's HTTPS router, then redeploy; look for middleware errors in **Proxy > Logs**.
- The application shows its own 404 after sign-in, or sign-in repeats → single application mode: the `/outpost.goauthentik.io/` router for the protected domain is missing or has the wrong host (see Route the outpost paths); domain level mode: confirm the cookie domain covers the protected hostname.
- Authentik runs on a different server → the `authentik-server-<service-uuid>` hostname works only on the server running Authentik. Deploy a separate outpost there (**Applications > Outposts** > type **Proxy** with a **Docker** integration for that server; set `docker_network: coolify` and `docker_map_ports: false`), then use `http://ak-outpost-<outpost-name>:9000` in the middleware and outpost service.

## Recovery path

- A broken forward-auth route can lock every user out of the protected application. Keep Coolify dashboard access on a separate domain and know how to remove the middleware label before protecting administrative services.
