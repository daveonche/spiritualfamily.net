# Docker Agent: Configuration (agent.yaml)

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-agent-config`).

## File structure and prompts

- Every config requires at least one agent under top-level `agents:`; `root` (or the first agent defined) is the entry point.
- Required agent properties: `model`, `description` (read by other agents for delegation), and `instruction` or `instruction_file` (mutually exclusive).
- Use `instruction_file` (relative path, no `..`) for long prompts; for agents loaded from an OCI reference or URL, inline `instruction` instead.

## Models, providers, and credentials

- Use inline `provider/model` shorthand or a named `models:` entry when you need `temperature`, `max_tokens`, `thinking_budget`, or reuse.
- Prefer `dmr/<model>` (Docker Model Runner) for offline/no-egress agents; add `fallback:` (`models`, `retries`, `cooldown`) for resilience-critical agents.
- Never hardcode API keys in `agent.yaml`, and never interpolate secrets with `${env.VAR}` inside `instruction`, `instruction_file`, or command prompts (expansion sends them to the model). Use `docker agent setup`, provider env vars, or custom `providers:` entries with `token_key: <ENV_VAR_NAME>`.

## Toolsets, teams, and safety

- Prefer containerized MCP servers from Docker's MCP catalog (`type: mcp`, `ref: docker:<name>`); use `defer: true` to load tools on demand when startup latency matters.
- Set `readonly: true` on reviewer/analysis agents (a `filesystem` toolset alone exposes writes).
- Pin external OCI `sub_agents` references to a digest (`name@sha256:...`) in production configs.
- Set `redact_secrets: true` on agents running `shell`/`fetch` against untrusted input (defense in depth), and set `max_iterations` on autonomous looping agents (default is unlimited).
