# Docker Agent: Running & Operating

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-agent-run`).

## Safety modes

- Choose the least permissive `--safety` mode: `strict` (ask every tool call), `balanced` (auto-approve safe calls, ask rest), `restricted` (auto-approve safe calls, deny rest), `autonomous` / `--yolo` (auto-approve all).
- Never default unattended runs (CI, cron, server) to `autonomous`/`--yolo`; use `--safety restricted` so unreviewed tool calls fail closed.
- Explicit CLI `--safety`/`--yolo` flags always override defaults baked into an alias.

## Sandbox isolation (`--sandbox`)

- `--sandbox` runs built-in toolsets inside an `sbx`-managed microVM; **exception:** local stdio MCP servers run on the host outside the VM (treat as trusted host integrations).
- Sandbox egress is default-deny; allowlist custom hosts permanently with `docker agent sandbox allow <host>` (`list` / `deny` to inspect or revoke).
- Prefer `runtime: {sandbox: true}` in `agent.yaml` over passing `--sandbox` every time (`--sandbox=false` overrides for one run).
- Sandboxes persist and are reused per workspace across runs; change the mount set (e.g., a new kit) to force a clean VM.

## Aliases, worktrees, and troubleshooting

- With no agent argument, `docker agent run` auto-discovers `docker-agent.yaml`, `docker-agent.yml`, `docker-agent.hcl` (not `agent.yaml`), then falls back to the `default` alias.
- `--worktree` (`-w`) cannot be combined with `--remote` or `--sandbox`. Headless (`--exec`) runs never auto-clean their worktree; resume a worktree run with `--session -1`, never by re-passing `--worktree`.
- Run `docker agent doctor ./agent.yaml` first for missing-model/credential errors before editing YAML; `403 Blocked by network policy` in sandbox mode means the host needs `docker agent sandbox allow <host>`.
