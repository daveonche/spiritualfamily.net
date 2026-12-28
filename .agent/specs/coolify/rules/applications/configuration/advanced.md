# Applications › Configuration › Advanced

Source: coollabsio/coolify-docs `content/docs/applications/configuration/advanced.mdx` @ main `7494fb3b`.

## Build

- **Build cache**: **Rebuild from scratch every time** (no cache reuse) vs **Use Docker build cache** (default); use **Deploy (without cache)** or **Redeploy (without cache)** when only the next deployment needs a clean build. For a Docker Compose application with a **Custom Build Command**, Coolify adds `--no-cache` to the command when it does not have it. A **Restart** starts the existing image when no build setting changed, also with **Rebuild from scratch every time**; a restart that must build still builds without the cache.
- **Build arguments**: **Inject build args automatically** (Coolify adds `ARG` instructions) vs **Managed manually in Dockerfile** (Dockerfile owns every `ARG`).
- **Source commit availability**: default **Runtime only (preserves cache)**; **Available during build** only when the image needs `SOURCE_COMMIT`.

## Deployment

- **Auto deploy**: **Deploy on push (webhooks)** (default; needs a working webhook/provider integration) vs **Manual deployments only**.
- Preview enablement + **PR deployment access** (Repository members only vs Public, fork PRs allowed) live on **Preview Deployments**; public previews run contributor-controlled code.
- **Older webhook deployments**: queued default **Cancel when a newer push arrives** (older queued webhook deployments cancelled; **Deploy every push** builds each push); building default **Let the build finish** (**Stop the build when a newer push arrives** also stops in-flight builds and forces the queued setting). Cancels only older webhook deployments with the same target (same application, server, and production/preview); a deployment that started to replace containers always finishes; manual/API/restart/rollback never cancelled. API: `is_auto_cancel_queued_deployments_enabled`, `is_auto_cancel_building_deployments_enabled`.
- **Network hosts during build** (default **Add network containers as hosts**): adds destination-network containers via `--add-host` so builds reach them by name; network membership changes rebuild cached layers — **Do not add (preserves cache)** when the build needs no container access. Preview containers never added; build-server builds get no hosts. API: `include_network_hosts_in_build`.

## Git

- **Submodules**: **Clone submodules**; the source/deploy key must reach private submodules; prefer relative URLs in `.gitmodules` for same-org private submodules; commit the new submodule pointer in the parent repo before deploying. With a GitHub App, GitLab, or Gitea source, Coolify also sends the source token to submodules on the source's host that use an SSH URL (`git@github.com:example/prisma.git` or `ssh://git@github.com/example/prisma.git`) without changing `.gitmodules`.
- **Git LFS**: enable only when the build needs LFS objects.
- **Clone depth**: **Shallow clone (latest commit only)** `--depth=1` vs **Full history** (tags, history-based versioning).

## Docker compose

- **Compose deployment**: **Raw (deploy file as-is)** removes Coolify's modifications — you supply proxy labels, networking, runtime config.
- **Predefined network**: join the destination network only for cross-resource communication; service DNS names can change after joining.

## Container

- **Consistent name (no rolling updates)**: application UUID as the name on every deployment; a fixed name prevents starting the replacement beside the current container — rolling updates unavailable.
- **Custom container name** (consistent mode): slugified, unique per server, also disables rolling updates.
- **Container Name Prefix** (generated mode): slugified, ≤ 30 chars, unique per server; `shop-api-20260908T141530`, Compose service `web-shop-api-...`. API: `custom_container_name_prefix`; `custom_internal_name` enables consistent naming — combining it with `is_consistent_container_name_enabled: false` returns `422`.

## Proxy (labels managed by Coolify)

- **Redirect HTTP to HTTPS** (Domains page): needs an existing HTTPS domain + DNS + certificate; does not convert HTTP-only domains.
- **Gzip compression**: disable when the app compresses responses or streams binary workloads. With Traefik, Coolify Proxy does not compress video, audio, image, PDF, and archive files or event streams (the `gzip-no-media` middleware), so range requests, seeking, and video playback in Safari keep working. An application deployed before Coolify v4.7.7 gets this behavior after its next deployment.
- **Strip prefixes**: forwards `/api/users` as `/users`; test routes after — app links/redirects may still carry the prefix.
- Manual-label mode hides these controls; edit the equivalent labels yourself.

## Operations

- **Stop grace period (seconds)**: empty = 30s default; whole number 1–3600; does not fix a process that ignores the shutdown signal.
- **Max restart count**: default `0` (disables the limit; applications with the old default `10` were changed to `0`); a positive whole number sets another limit; Coolify stops the app and notifies when the limit is hit.
- Most dropdowns + grace period + restart count save immediately; container-name fields and GPU config use **Save changes**; redeploy/restart after changing image, name, proxy, network, shutdown, logging, or GPU settings.

## Logs

- **Log drain**: forward to the server's log-drain endpoint; rejected when draining is not enabled on that server.

## GPU (non-Compose only; drivers + container runtime required on the server)

- **Detected GPUs** box: per-server NVIDIA GPU list (index, name, memory GB, UUID) from `nvidia-smi` plus an NVIDIA Container Toolkit check, collected on server validation and **Refresh GPUs** (disabled until the connection validates). Messages: not checked yet → refresh; no GPU found → install the driver; toolkit not found → install/configure the toolkit, restart Docker, refresh.
- **GPU access → Enabled** adds a Compose GPU device request; Coolify then ignores `--gpus` from Custom Docker Options (log message) — one method only.
- **GPU driver**: e.g. `nvidia`; empty = Coolify sets no driver and Docker selects.
- **GPU count** (whole number or `all`) OR **GPU device ids** (comma list, index or UUID from Detected GPUs) — use one, not both; setting both is rejected. Both empty = all GPUs; older configs with both: count wins.
- **GPU options**: one `key=value` pair per line or a YAML mapping; an invalid format is rejected on change. Validation applies only to values you change — older untouched values do not block other changes; invalid older values are ignored with a log message.
