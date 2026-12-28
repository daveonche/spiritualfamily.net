# Core › Security › Credentials › API Tokens

Source: coollabsio/coolify-docs `content/docs/core/security/credentials/api-tokens.mdx` @ main `7494fb3b`.

## Scope

- API tokens authenticate integrations, scripts, deploy webhooks, and MCP clients to Coolify. Each token belongs to the user who creates it, is bound to the active team, and carries selected permissions and access.
- WARNING: treat an API token as a password — it grants access without an interactive sign-in or 2FA challenge. Store it in a secret manager, never commit it to a repository, and revoke it immediately if it is exposed.

## Before you create a token

- Switch to the team that owns the resources the integration must access — a token cannot access another team's resources.
- Self-hosted: **Settings > Advanced** > set **API access** to **Enabled**. Coolify Cloud keeps API access available, so Cloud users do not enable the instance-wide setting.
- When callers use predictable source addresses, set **Allowed IPs** to the required IP addresses or CIDR ranges.
- Decide the smallest permission set, the narrowest access, and the shortest practical expiration period.

## Create a token

- **Keys & Tokens** (main sidebar) > **API Tokens** > **New token** (opens the **New API token** form).
- **Description**: identifies the caller and purpose (e.g. `production-status-monitor`, `docs-deploy-workflow`); 3–255 characters.
- **Expires in**: `7 days`, `30 days`, `60 days`, `90 days`, `1 year`, or `Never`. Prefer an expiration for automation that can be rotated; use `Never` only when the integration cannot be rotated safely on a schedule.
- **Permissions**: select only the permissions required — review the table below before using `write`, `delete`, `read:sensitive`, or `root`.
- **Access**: under **Resources**, choose **All resources in the team** or **Selected projects, environments, or resources** (pick the items in **Selected**) — see Token access before limiting a token.
- **Create token** > copy the token from the **Copy your token** window before closing it — Coolify does not show the complete value again. Store it in the caller's secret manager; if the value is lost, roll the token (see Manage a token) to get a new value.

## Token permissions

| Permission | Use it for | Important behavior |
| :--- | :--- | :--- |
| `read` | List and inspect resources. | Sensitive response values remain redacted. |
| `read:sensitive` | Read secrets, logs, passwords, private keys, environment values, and Compose content returned by supported endpoints. | Coolify also adds `read` when this permission is selected. |
| `write` | Create and update resources through write endpoints. | It cannot delete — add `delete` when the caller must delete. |
| `delete` | Delete resources, environment variables, storages, backups, scheduled tasks, and tags, and detach a tag. | Every `DELETE` request requires `delete` or `root`. |
| `deploy` | Trigger deployments, restarts, stops, cancellations, and deploy webhooks (`/api/v1/deploy`). | With `write`, it also applies changes that run on servers at once, such as scheduled tasks, proxy configuration, and imports. |
| `root` | Bypass the `read`, `write`, `delete`, and `deploy` permission checks on API endpoints. | Instance-wide **API access** and IP allowlist controls and the token's access still apply. Only team administrators and owners can create this token. Selecting it removes the other permissions because they are unnecessary. |

- If an integration depended on `write` for deletes before v4.6.0, edit its token to add `delete`. Verify the owner's role and resource access for those operations.
- Use `read` for inventory and monitoring, `deploy` for a deployment-only workflow, and `write` only when the caller must change configuration. Add `delete` only when the caller must delete, and `read:sensitive` only when redacted values are insufficient.
- Team administrators and owners can select every permission; a member can select only the permissions their own team access includes. Most sensitive values are returned only when the token owner is a team administrator or owner. The token of a Member gets the secrets of an application, service, database, or environment variable when the access of the Member includes **Read secrets** on that resource. Team credentials and server secrets stay hidden from Members. Container logs need only `read:sensitive`.
- A `root` token still belongs to one team and its owner must remain a member of that team — it does not provide cross-team access.

## Token access

- A token never gets more access than its owner. **All resources in the team** can use every endpoint its permissions allow; a member with access to only some projects or resources can create only limited tokens.
- A token limited to **Selected projects, environments, or resources**: sees only the selected items (a selected project includes its environments and resources; a selected environment includes its resources); can use only the endpoints for applications, services, databases, projects, deploy webhooks (`/deploy`), deployments, resources, the version, and vulnerabilities — team-level endpoints (servers, keys, Git sources, notifications) return `403 Forbidden`; does not receive server secrets (Sentinel token, log drain keys, saved proxy configuration) in application/service/database responses.
- The **Issued tokens** list shows **All resources in the team** or the selection count (e.g. `2 projects, 1 resource`) — select the numbers to see the items. A deleted item shows as `Unavailable project`/`Unavailable environment`/`Unavailable resource`: edit the token and remove it — a member's token stops working until you do.

## Make a test request

- Send the complete token as a Bearer credential:

```sh
export COOLIFY_URL="https://coolify.shadowarcanist.com"
export COOLIFY_TOKEN="<api-token>"

curl --fail-with-body \
  --header "Authorization: Bearer $COOLIFY_TOKEN" \
  "$COOLIFY_URL/api/v1/team"
```

- A successful request returns the team bound to the token. A token limited to selected projects, environments, or resources gets `403 Forbidden` from this team-level endpoint — test it with `GET /api/v1/projects` instead. Do not paste a real token directly into shell history — load it from the caller's secret store in production.

## Team and role scope

- Coolify records the active team when the token is created; switching teams later does not change an issued token.
- Create a separate token for each team an integration must access.
- Removing the token owner from the team makes the token invalid.
- If the token owner loses access that the token uses, the token stops working and returns `403 Forbidden` — the owner can edit the token to remove that access, or revoke it.
- Changing a user's password revokes that user's API tokens.
- Removing a member, downgrading a member's role through Coolify, or deleting a team revokes affected team tokens.
- The **Issued tokens** list shows only the signed-in user's tokens for the active team — switch teams to see your tokens of another team; a user can manage their own tokens but cannot copy a secret value again.
- A team that requires two-factor authentication does not block its API tokens — the requirement applies only to dashboard sign-in.

## Manage a token

- **Keys & Tokens > API Tokens** > the **Token actions** menu (`...`) at the end of the token's row:
  - **Edit**: change **Description**, **Expires in**, **Permissions**, and **Access** in the **Edit API token** form > **Save changes** — the token value does not change; clients get the new access on their next request. **Keep current** keeps the expiry date; another choice sets a new expiry from today.
  - **Pause**: stop the token without deleting it — returns `401 Unauthenticated` from the API and cannot authenticate to the MCP server; the list marks it **Paused**.
  - **Resume**: let a paused token authenticate again — the value does not change.
  - **Roll**: replace the secret (description, permissions, access, and expiry unchanged) — enter the token description to confirm > **Roll token**; the current secret stops working at once; copy the new value from the **Copy your token** window.
  - **Revoke**: delete the token permanently — enter the token description to confirm > **Revoke token**.

## Rotate a token

- Rotate before it expires or whenever its storage or caller changes. **Roll** is the quickest way — the previous secret stops working at once, so update the integration immediately after rolling.
- To rotate without an interruption, use a replacement token:
  1. Create a replacement with the same team and only the permissions and access still required.
  2. Copy the replacement into the integration's secret store.
  3. Make a test request with the replacement.
  4. Revoke the previous token.
  5. Confirm the integration keeps working and the previous token now returns `401 Unauthenticated`.
- An expired token is rejected automatically. Coolify checks every hour for tokens that expire soon — it warns 7 days before expiry (24 hours for a token living 7 days or less) through every enabled notification channel of the token's team; editing a token's expiry sends a new warning before the new date.
- When a client sends too many failed REST API requests with a token, Coolify blocks the token for the REST API for a short time and notifies its team; MCP requests are not counted (see the instance environment-variables rule, API failed request limit).

## Troubleshoot

- 401 Unauthenticated → confirm the complete, current token appears after `Bearer` (a roll replaces the value), has not expired, been paused, or been revoked, and still belongs to a user who is a member of the token's team. A password change, team removal, or team deletion can revoke or invalidate the token.
- 403 Forbidden → self-hosted: confirm **API access** is enabled and the caller's IP matches **Allowed IPs**. Then check the endpoint's required permission and the token's access — a token limited to selected projects, environments, or resources cannot use team-level endpoints; if the message says the token has more access than you have, the token owner lost access: edit the token or revoke it.
- Sensitive values are redacted → create or use a token with both `read` and `read:sensitive`, or a `root` token only when full administrative access is required; the token owner must be a team administrator or owner, or a Member with **Read secrets** on the resource (team credentials and server secrets stay hidden from Members), and server secrets also need a token with **All resources in the team**; locked environment variable values are never returned.
- The expected resource is missing → it may be outside the token's access: edit the token and add the resource, or select **All resources in the team**. It may also belong to another team — switch to that team and create a separate token; an issued token's team cannot be changed.
- The token value is no longer visible → Coolify displays the complete token only in the **Copy your token** window after you create or roll it; if the value was not saved, roll the token and store the new value.
