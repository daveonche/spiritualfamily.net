# MCP › Capabilities › Logs

Source: coollabsio/coolify-docs `content/docs/mcp/capabilities/logs.mdx` @ main `4445fa9a`.

## Tools

| Tool | Permission | Purpose |
| --- | --- | --- |
| `get_logs` | `read:sensitive` | Fetch recent logs for an application, database, service, or service child. |
| `get_deployment` | `read:sensitive` | Optionally return a capped, best-effort-redacted deployment log summary with `include_log_summary=true`; set the length with `log_lines` (default `40`, maximum `100`). |
| `get_application_preview` | `read:sensitive` | Fetch container logs of a preview deployment with the `logs` action. |

## Usage

- `get_logs` requires a running container on a reachable server.
- It returns 100 lines by default and up to 500 lines, and may return a structured failure reason with suggested next tools.

## Response boundaries

- Log redaction is best effort, not a guarantee.
- Do not send unrestricted production logs to an AI client unless required.
- A resource's **Environment values in logs** setting also applies to supported MCP log output; locked values and recognized secret formats stay redacted even with **Hide locked values only**.
