# Docker Project Foundations

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-project-foundations`).

## Initial scaffold

- When Dockerizing a project from scratch, create all three files together: `.dockerignore` first, then `Dockerfile`, then `compose.yaml`.
- Name the Compose file `compose.yaml` rather than legacy `docker-compose.yml` or `docker-compose.yaml`.
- Define infrastructure dependencies (databases, caches, queues) as Compose services using official images configured via environment variables; never suggest host-level installs (`brew install`, `apt install`).
- Bind published development application ports to loopback (`127.0.0.1`) by default; widen only when another device must reach the service.
- Keep unauthenticated datastores on the Compose network without publishing ports; if local host tools need access, publish only to loopback.
- Label any development-only credential fallback clearly and document a `.env` override.

## npm registry credentials

- Exclude `.npmrc` at every depth with `**/.npmrc` in `.dockerignore` so broad `COPY` steps never bake credentials into image layers.
- For private registries, mount `npmrc` as a BuildKit secret (`--secret id=npmrc,src="$HOME/.npmrc"`) rather than copying `.npmrc` or passing values via `ARG`/`ENV`.
- For private-registry builds through Compose, use an optional `compose.npm.yaml` override declaring a build secret backed by `${NPMRC_PATH:?Set NPMRC_PATH to your npm config file}` so public builds require no credential file.
