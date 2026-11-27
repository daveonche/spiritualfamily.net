# Docker Compose Patterns

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-compose-patterns`).

## Services, health checks, and dependencies

- Use `compose.yaml` as the canonical filename; use `compose.override.yaml` for development-only settings (bind mounts, debug ports, dev env vars).
- Prefer `develop.watch` over manual bind mounts for development: `action: sync` for source code, `action: rebuild` for dependency manifests, `action: sync+restart` for config files.
- Always pair `depends_on` with `condition: service_healthy` and a `healthcheck` on the target service (native tools like `pg_isready`, `redis-cli ping`, `mysqladmin ping`).
- For distroless, scratch, or hardened images without a shell or `curl`, use a lightweight healthcheck sidecar (`network_mode: "service:<app>"`, `entrypoint: ["sleep", "infinity"]`, low memory limit) and have dependents wait on the sidecar's `service_healthy`.

## Environment and validation

- Never hardcode secrets in `compose.yaml`; use `env_file:` (with `.env` in `.gitignore`) or Compose `secrets:`.
- For local-development defaults in `environment:`, use variable substitution fallbacks (`${DB_PASSWORD:-postgres}`), never bare plaintext passwords.
- Validate with `docker compose config --quiet` by default; plain `docker compose config` prints interpolated and `env_file` credentials.

## Destructive Compose commands

- Before running `docker compose down -v` / `--volumes`, `docker compose rm -v`, or `docker volume rm` / `prune` on a Compose project's volumes, state exactly which data will be deleted and get explicit user confirmation.
- Use `docker compose down` (without `-v`) or `docker compose restart` when only restarting services or reclaiming containers/networks.
- Volumes declared `external: true` are not removed by `down -v`; treat their deletion as standalone volume removal (see `rules/docker-destructive-guardrails.md`).
