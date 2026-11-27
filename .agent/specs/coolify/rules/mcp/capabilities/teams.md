# MCP › Capabilities › Teams

Source: coollabsio/coolify-docs `content/docs/mcp/capabilities/teams.mdx` @ main `4445fa9a`.

## Scope

- Team tools identify the team bound to the API token and list its members.

## Tools

| Tool | Purpose |
| --- | --- |
| `get_current_team` | Return the team associated with the token, including MCP status. |
| `list_team_members` | List members of that team. |
| `list_audit_events` | List audit events of the team, newest first — team admins and owners only; actor emails, IPs, and metadata need `read:sensitive`. |
| `manage_notifications` | Read (`get`, `read`) or change (`update`, `write`) the settings of one notification channel. |

## Team scope

- MCP never switches teams during a request.
- Create a separate token for each team a client must access.
