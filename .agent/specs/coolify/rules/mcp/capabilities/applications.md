# MCP › Capabilities › Applications

Source: coollabsio/coolify-docs `content/docs/mcp/capabilities/applications.mdx` @ main `4445fa9a`.

## Tools

| Tool | Purpose |
| --- | --- |
| `list_applications` | List applications with filters for tag, project, environment, server, status, or name. |
| `get_application` | Inspect one application by UUID. |
| `list_application_previews` | List pull-request preview deployments for an application. |
| `get_application_preview` | Inspect one preview (`get`, `read`) or read its container logs (`logs`, `read:sensitive`). |
| `list_rollback_images` | List the images that `rollback_application` can use. |

## Create and manage applications

| Tool | Actions |
| --- | --- |
| `create_application` | `public`, `github_app`, `gitea_app`, `deploy_key`, `dockerfile`, `docker_image` (`write`); `instant_deploy` also needs `deploy`. |
| `manage_application` | `update`, `clone`, `add_server` (`write`); `move` (`write`, confirm); `delete` and `remove_server` (`delete`, confirm); `instant_deploy` and `clone_volumes` also need `deploy`. |
| `manage_preview` | `create` (`deploy`); `update` (`write`); `delete` (`delete`, confirm). |

- Actions marked **confirm** need `confirm=true` — ask the user before your client sends it.
- `gitea_app` creates an application from a private repository through a connected Gitea App: give `gitea_app_uuid` and `git_repository` as `owner/name`.
- `manage_preview` `create` opens a preview or redeploys an existing one: a `deploy` token can only redeploy an existing preview without changes; opening a preview, changing its pull request URL, git type, or Docker tag, or choosing a commit also needs `write`. To roll back an application, see the deployments capability rule.

## Response boundaries

- Application details can include configuration metadata.
- Environment values and other sensitive fields remain subject to token permissions and redaction.
