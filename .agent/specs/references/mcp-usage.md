# MCP Usage and On-Demand Bridge

Cross-cutting rules for keeping Model Context Protocol (MCP) token usage low across `.agent/specs/` packs. Spec packs remain the source of truth for static conventions; MCP is used only for live state or actions.

## Core rules

- **Off by default:** Do not keep MCP servers always connected. Always-on tool schemas (the JSON descriptions of available tools and parameters) are resent on every turn.
- **CLI first:** Prefer a direct CLI command when one exists. Fall back to MCP only when a system exposes no equivalent CLI or needs live MCP-only state.
- **Write raw output to `.log/`:** Run MCP calls through a one-shot bridge command under the `/code` gate, redirect raw JSON or logs to `.log/<pack>-mcp.log`, and read only bounded summaries (`jq`, `grep`, `tail -n 20`). Never paste full tool payloads into chat.
- **Confirm mutations:** Read-only calls may run when routed. Calls that create, update, stop, or delete resources require an explicit `[STOP]` confirmation and a record in the closing commit body (see Durable Step Records in `.agent/AGENTS.md`).
- **Least privilege and secrets:** Use scoped tokens and tool allowlists. Read credentials from environment variables only; never commit them or echo them into logs. Treat redaction as best effort.
- **Freshness split:** A pack's `references/source-listing-<version>.json` checks documentation freshness; MCP checks runtime state.

## On-demand bridge pattern

Use a one-shot CLI wrapper or client call that exits after one request and captures output into `.log/`:

```bash
mkdir -p .log && <mcp-bridge-cmd> > .log/<pack>-mcp.log 2>&1 && { echo OK; tail -n 20 .log/<pack>-mcp.log; } || { echo FAILED; grep -nE "error|ERROR|401|403|404" .log/<pack>-mcp.log | tail -n 20; }
```

Extract only the fields needed for the current step (for example with `jq` and `cut -c1-300`), keeping output at or below 20 lines.

## Pack coverage matrix

Status reflects what is verified in this repository's `.agent/specs/` files and upstream READMEs referenced by each pack's `references/source-listing-*.json` manifest. Packs marked `CLI-first / TBD` have no verified MCP server/client bridge for their pack yet.

| Pack | Status | Bridge target / notes |
| :--- | :--- | :--- |
| `android` | CLI-first / TBD | No freshness JSON manifest yet; use CLI tools with `.log/` redirect. |
| `coolify` | Opted in (`.log/coolify-mcp.log`) | Streamable HTTP MCP in `.agent/specs/coolify/rules/mcp/` (Bearer auth, paginated lists, `get_logs`). |
| `docker` | Opted in (`.log/docker-mcp.log`) | Docker Agent MCP catalog and sandbox boundary in `.agent/specs/docker/rules/docker-agent-config.md` and `rules/docker-agent-run.md`. |
| `elgg` | CLI-first / TBD | `source-listing-7.2.0.json` lists `docs/guides/*.rst` without a repo URL; use CLI tools with `.log/` redirect. |
| `expo` | Opted in (`.log/expo-mcp.log`) | Upstream `expo/skills` README documents `Expo MCP Server`; no pack-local MCP rule file distilled yet. |
| `ios` | CLI-first / TBD | Upstream `garrytan/gstack` README (`mcp=1`) forbids `mcp__claude-in-...`; no MCP server verified. |
| `modern-web-guidance` | CLI-first / TBD | Upstream `GoogleChrome/modern-web-guidance` README (`mcp=5`) covers `webmcp` (`agentic-forms`), not a live MCP server bridge. |
| `odoo` | CLI-first / TBD | No freshness JSON manifest yet; use CLI tools with `.log/` redirect. |
| `pentest` | Opted in (`.log/pentest-mcp.log`) | Upstream `usestrix/strix` README documents connecting external MCP servers; no pack-local MCP rule file distilled yet. |
| `php-best-practices` | CLI-first / TBD | Upstream `AsyrafHussin/agent-skills` README (`mcp=5`) has sibling `laravel-mcp` only, not inside `php-best-practices`. |
| `rails` | CLI-first / TBD | Upstream `rails/rails` README has 0 MCP mentions; use CLI tools with `.log/` redirect. |
| `skill-creator` | CLI-first / TBD | Upstream `anthropics/skills` README (`mcp=1`) mentions MCP only in repo intro; no MCP server verified. |

## Opting a pack into a bridge

Keep pack `SKILL.md` files minimal. When a pack has a verified MCP server, add one short `## Live state (on-demand MCP)` note referencing this file, its `.log/<pack>-mcp.log` filename, its read-only vs mutating tool split, and its existing MCP rule file. Pair every `SKILL.md` edit with `SKILL.meta.md` per `.agent/specs/references/spec-pack-standard.md`.
