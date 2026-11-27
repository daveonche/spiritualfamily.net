# Docker Destructive Command Guardrails

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-destructive-guardrails`).

## Core rule

- Before running or recommending any irreversible or destructive Docker CLI command, state exactly what will be deleted, stopped, or lost, and get explicit user confirmation.
- Never run destructive cleanup commands as a default troubleshooting reflex for disk space, stuck containers, or stale caches.

## Container lifecycle tiers

- **Tier 1 (low-friction, no blocking confirmation):** Applies only to `docker rm <name>` on an already-stopped container, or `docker rm -f <name>` on a container the agent itself created and started this session for testing/debugging — and only when targeting one specific identified container, with no known unpersisted state at risk, on an explicit user ask. Remove, state what was done, and proceed.
- **Tier 2 (explicit confirmation required):** Always applies to `docker kill`, `docker container prune`, any unscoped sweep (e.g., `docker rm -f $(docker ps -aq)`), `docker rm -f` on any container not meeting every Tier 1 condition, any container the agent did not create, and any agent-initiated cleanup.
- **`docker stop` (reversible, outside tiers):** Treat like Tier 1 on the agent's own test/debug container from this session; on any other container, state that it will stop and lose unsaved in-memory state, and get confirmation first.

## Flat-rule commands (always confirm)

- `docker system prune` (deletes stopped containers, unused networks, dangling images, build cache; `-a` adds unused tagged images; `--volumes` deletes unused *anonymous* volumes only, not named volumes).
- `docker rmi` / `docker image rm`, `docker image prune -a`.
- `docker network rm`, `docker network prune`.
- `docker builder prune` (`-a`/`--all` also clears shared/internal cache, forcing cold rebuilds) and `docker buildx rm` (removes a builder instance, not just cache).
- `docker context rm` (`-f` forces removal even when the context is currently in use).
- Standalone `docker volume rm` / `docker volume prune` (`-a`/`--all` widens scope to named volumes; also applies to `external: true` volumes in Compose).
