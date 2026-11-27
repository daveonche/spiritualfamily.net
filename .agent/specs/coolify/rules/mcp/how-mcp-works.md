# MCP › How MCP Works

Source: coollabsio/coolify-docs `content/docs/mcp/how-mcp-works.mdx` @ main `4445fa9a`.

## Connection flow

- Coolify exposes an MCP server at `/mcp`; an MCP-compatible client sends Streamable HTTP requests to that endpoint with a Coolify API token.

1. Enable MCP for the Coolify instance in **Settings > Advanced > API and MCP** — required on self-hosted instances; Coolify Cloud has it enabled.
2. Keep MCP enabled for the team the token belongs to.
3. Create an API token for that team.
4. Configure the client with the endpoint and Bearer token.
5. The client negotiates MCP capabilities and calls tools, reads resources, or uses prompts.

## Authentication and scope

- The client sends the complete token as a Bearer credential:

```http
Authorization: Bearer 67|abcthisisa123dummytoken
```

- The token is bound to one Coolify team; MCP only returns resources owned by that team. Create one token per team when a client needs access to multiple teams.
- A token limited to selected projects, environments, or resources sees only those resources; MCP does not list team-level tools for it, such as `get_current_team` and the server tools. A token can never do more than its owner can do in the team.
- The instance MCP setting must be enabled before `/mcp` responds. Team admins and owners can disable MCP for individual teams.
- A disabled instance returns `404`; a disabled team returns `403`. On self-hosted instances, the **Allowed IPs** list in **Settings > Advanced** also applies to `/mcp`; the **MCP server** switch controls `/mcp` independently of REST **API access**. A team that requires two-factor authentication does not block MCP tokens.

## MCP primitives

| Primitive | Role |
| --- | --- |
| Tools | Perform Coolify queries and operations. Read tools need `read`; deployment and lifecycle tools need `deploy`; `get_logs` needs `read:sensitive`; each action of a `create_*` or `manage_*` tool has its own permission (`write` for create/update, `delete` for delete actions). MCP hides the tools and actions the token cannot use; most read tools are listed also for a token without `read` but then return `Missing required permissions: read` — the SKILL.md capabilities index groups tools by task. |
| Resources | Read-only addresses an MCP client can request directly; Coolify currently exposes an infrastructure overview and an application summary resource. |
| Prompts | Guided workflows; Coolify provides prompts for troubleshooting applications and explaining failed deployments. |

## Response boundaries

- Coolify returns structured responses with `data` and may include `_pagination`, `_actions`, or failure details.
- Configuration snapshots and full deployment logs are not returned.
- Environment values are returned only by `get_env_values`, which needs `read:sensitive` and a team admin or owner.
- Log summaries are capped and best-effort redacted.
