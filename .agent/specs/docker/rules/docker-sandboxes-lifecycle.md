# Docker Sandboxes: Lifecycle & Workspace Isolation

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-sandboxes-lifecycle`, standalone `sbx` CLI).

## Creating, running, and reattaching

- `sbx run AGENT [PATH...]` creates if needed and attaches (use `-d`/`--detached` to print the ID and exit); `sbx create AGENT [PATH...]` creates without attaching.
- **Omitting `PATH` differs by subcommand:** `sbx run claude` mounts the current directory; `sbx create claude` mounts nothing at all. Always pass a path explicitly with `sbx create` when a workspace is intended.
- Relative local kit references must be explicit paths (`./my-kit`); a bare name is treated as an agent/sandbox name, never a directory.
- Prefer `sbx run --name NAME` to reattach; bare `sbx run NAME` is deprecated.

## Workspace isolation (`--clone` vs bind mount)

- `--clone` is creation-time only: the host repo is mounted read-only and the agent commits to an in-container clone exposed via a `sandbox-<name>` git remote.
- `--clone` preconditions (all checked at creation): an explicit `PATH` is given, it is inside a Git repo, it is not a Git worktree, and `.git` is a real directory (not a file/submodule/`--separate-git-dir`).
- Passing `--clone` on reattach is a no-op only on an existing clone-mode sandbox; on a bind-mounted sandbox it errors rather than converting.
- Removing or pruning a clone-mode sandbox permanently discards unfetched commits. Run `git fetch sandbox-<name>` first (populates both `refs/remotes/sandbox-<name>/*` and survivor `refs/sandboxes/<name>/*`).
- Extra positional paths mount additional workspaces; `:ro` blocks writes, not reads — never mount secrets/credentials files with `:ro`.

## Stopping, removing, and ad-hoc commands

- `sbx rm` and `sbx prune` are irreversible and destroy sandbox state, sandbox-scoped secrets, and unfetched clone commits. Preview `sbx prune` with `--dry-run` first; never pass `--force` by default.
- Current `sbx prune` filter flag is `--filter until=VALUE` (RFC 3339, Unix timestamp, or Go duration); older builds may only advertise legacy `since=`.
- `sbx cp SRC DST` copies between host and one sandbox (`SANDBOX:PATH` on exactly one side); sandbox-to-sandbox copy is unsupported.
- `--cpus`, `--memory`/`-m`, and `-p`/`--publish` on `create`/`run` are creation-time only; manage ports after creation with `sbx ports`.
