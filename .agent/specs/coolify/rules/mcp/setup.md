# MCP › Setup

Source: coollabsio/coolify-docs `content/docs/mcp/setup.mdx` @ main `7494fb3b`.

## Before you begin

- Use Coolify Cloud or a self-hosted Coolify instance with a public HTTPS URL.
- On self-hosted Coolify, allow the client's source address in **Settings > Advanced > Allowed IPs**, if an allowlist is configured — MCP has its own enable switch and works while REST **API access** is disabled.
- Choose the team whose resources the client must access.
- Create an API token with the smallest required permissions — see the api-tokens rule.
- WARNING: an MCP client can use every operation allowed by its token. Store the token in the client's secret configuration, never commit it, and revoke it if exposed.
- WARNING: on a self-hosted instance, MCP is disabled by default — you must turn on MCP for the instance before a client can connect (**Settings > Advanced** > **API and MCP** > **MCP server** → **Enabled**; until then `/mcp` returns `404`). On Coolify Cloud, MCP is already enabled.

## Example values

- Coolify URL: `https://app.coolify.io`
- MCP endpoint: `https://app.coolify.io/mcp`
- API token: `67|abcthisisa123dummytoken`

## Enable MCP

- Coolify Cloud: the instance MCP endpoint is already enabled — continue with creating the token. Team access is enabled by default, but check team settings if a client receives `403`.
- Self-hosted via dashboard: required, and only an instance admin (an admin or owner of the root team) can change it. **Settings > Advanced** > in the **API and MCP** section, set **MCP server** to **Enabled** — Coolify saves the change immediately. The **API access** setting does not control MCP.
- MCP must also be enabled for the team of the token — it is enabled by default. To check it, open **Team > General**, make sure **MCP server** is **Enabled for this team**, then **Save changes**; team admins and owners can change this setting.
- If you use **Allowed IPs** in **Settings > Advanced**, the list also applies to `/mcp` — add the IP address of the machine that runs the MCP client.
- Self-hosted via API: an instance admin can enable or disable the instance endpoint with a `write` or `root` API token of the root team; the source IP must match **Allowed IPs** when configured — replace the example URL with your instance's domain:

```sh
export COOLIFY_URL="https://coolify.example.com"
export COOLIFY_ROOT_TOKEN="67|abcthisisa123dummytoken"

curl --fail-with-body --request POST \
  --header "Authorization: Bearer $COOLIFY_ROOT_TOKEN" \
  "$COOLIFY_URL/api/v1/mcp/enable"
```

- The endpoint returns `MCP server enabled.`; disable it with `POST /api/v1/mcp/disable`.
- These endpoints require a token with `write` or `root` that belongs to the root team (team ID `0`), and the token owner must be an instance admin (an admin or owner of the root team); any other token receives `403`. These endpoints remain available while REST **API access** is disabled.

## Create an MCP token

- Create a token from **Keys & Tokens > API Tokens** while the required team is active.
- Coolify displays the complete token only once — copy it into the client's secret configuration before you close the **Copy your token** window.
- Use `read` for inventory and inspection; add `read:sensitive` only for supported sensitive data or log summaries; add `deploy` for deploy, start, stop, restart, cancel, and rollback operations; add `write` to create or update resources with the `create_*` and `manage_*` tools; add `delete` to delete resources, environment variables, storages, backups, scheduled tasks, or tags (`write` does not include it; if you upgraded from before v4.6.0, review existing tokens for workflows that need to delete); do not use `root` for normal MCP clients.
- A token can never do more than its owner can do in the team. MCP hides the deployment tools, `get_logs`, and the `create_*` and `manage_*` actions that the token's permissions do not allow; most read tools are listed also for a token without `read`, but they need `read` to run.
- MCP endpoint URL: `https://app.coolify.io/mcp`.

## Connect a client

- URL: `https://app.coolify.io/mcp`
- Transport: Streamable HTTP
- Authorization: `Bearer 67|abcthisisa123dummytoken`
- Client guides: see the claude-code, cursor, or other-clients rules.

## Verify access

- Ask the client to call `get_current_team` or `get_infrastructure_overview`.
- The response should contain the team and resources associated with the token. A token limited to selected projects, environments, or resources does not get `get_current_team` — use `get_infrastructure_overview` for it.
