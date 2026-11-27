# Docker Sandboxes: Declarative sbxenv.yaml

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-sandboxes-env`, standalone `sbx env`, experimental schemaVersion `"1"`).

## File resolution, merging, and workspace

- Project files must be named `sbxenv.yaml`; `.sbxenv.yaml` is only read from the user's home directory as a base layer when no `PATH` argument is given (naming any `PATH` skips `~/.sbxenv.yaml`).
- Required fields: `schemaVersion: "1"` and `agent:`. Passing multiple `PATH` arguments deep-merges them in order (`docker compose -f` semantics).
- Two environment files in the same directory collide on the default sandbox name unless each sets an explicit `name:` (or `--name` is passed).
- Omitting `workspace:` mounts nothing. Relative `workspace:` and kit paths resolve against the declaring file's directory (`${{ env.fileDir }}`); `${{ env.projectDir }}` names the project directory; bare `$` is literal.
- Default read-only masking of environment files is complete only at a mount's root; in a subdirectory of a read-write mount, the sandbox can rename the parent directory and recreate the path (`sbx env plan` warns on this). Set `sandboxOptions.writableEnvFiles: true` only as an explicit trust downgrade.

## Host lifecycle commands and approval plan

- `lifecycle:` (`initialize`, `postCreate`, `preRemove`) runs **on the host with user privileges**, not inside the sandbox.
- `initialize` runs on every `create` and `run` (including reattach) and must be idempotent. `postCreate` runs once after creation. `preRemove` runs before `sbx env rm` (a failure warns but does not block removal). `sbx env exec` runs no lifecycle commands and requires an existing sandbox.
- Files with any `lifecycle:` command prompt for approval on every invocation unless `sbx settings set env.rememberHostCommands true` is set. Never default to `-y`/`--auto-approve` or `rememberHostCommands` for unreviewed files or kits.
- `sbx env plan` previews all changes without modifying anything.

## Secrets, registries, bindings, and MCP

- Never write literal `value:` secrets into a checked-in `sbxenv.yaml`; use `ref:` or `command:`.
- `secrets:` and `registries:` are sandbox-scoped and removed by `sbx env rm`. `bindings:` (global `credentials.yaml`) and `mcp.servers:` (host-global) are left in place by `sbx env rm` (pass `--prune-bindings` to remove bindings).
