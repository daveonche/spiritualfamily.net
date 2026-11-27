# Docker Build Strategies

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-build-strategies`).

## Multi-stage and COPY --link

- Name every stage explicitly (`FROM ... AS build`, `FROM ... AS runtime`) and copy only final artifacts into the smallest suitable runtime base (`scratch`, distroless, `alpine`, or `slim`).
- Use `COPY --link` when copying from a prior stage or adding static files to make the layer independent of prior layers.
- When combining `COPY --link` with `--chown`, always use numeric `UID:GID` (e.g., `--chown=1001:1001`), never named users — `--link` creates an independent layer where named users from prior `RUN` instructions are unavailable.

## Cache mounts

- Bind-mount dependency manifests (`package.json`, `go.mod`, `requirements.txt`) into read-only install steps instead of `COPY`-ing them into a layer.
- Use BuildKit cache mounts for package managers (`go/pkg/mod`, `/root/.npm`, `/root/.cache/pip`).
- For `apt`, mount both `/var/cache/apt` and `/var/lib/apt` with `sharing=locked`; no `rm -rf /var/lib/apt/lists/*` cleanup is needed because the cache lives outside the image layer.
- For `apk` on Alpine, mount `/etc/apk/cache` with `sharing=locked` and drop `--no-cache` so downloaded packages populate the mounted cache.

## Build secrets and SSH mounts

- Use `RUN --mount=type=secret` with `required=true` when the build always needs the credential and `required=false` only when public-only builds can succeed without it.
- Never echo, expand, or interpolate `/run/secrets/<id>` into shell arguments that may appear in build logs (`--progress=plain`).
- For `RUN --mount=type=ssh`, populate `/root/.ssh/known_hosts` inside the same `RUN` (never `StrictHostKeyChecking=no`); pin published host-key fingerprints when stronger assurance is needed.
- Forward only the key the build needs: use a dedicated `ssh-agent` (`ssh-add -l` to verify) or pass an unencrypted deploy key via `--ssh default=<key-file>` (BuildKit rejects passphrase-protected key files directly).

## Non-root runtime

- Create a dedicated system user/group with explicit numeric UID/GID, set ownership on application files, and place `USER` after all file operations and before `ENTRYPOINT`/`CMD`.
- On distroless images, use `USER nonroot:nonroot`.
