# MCP › Capabilities › Environment and Storage

Source: coollabsio/coolify-docs `content/docs/mcp/capabilities/environment-and-storage.mdx` @ main `4445fa9a`.

## Tools

| Tool | Permission | Purpose |
| --- | --- | --- |
| `list_env_keys` | `read` | List environment-variable key names for an application, database, or service. Never returns values. |
| `list_shared_env_keys` | `read` | List shared key names at project or environment scope. Never returns values. |
| `get_env_values` | `read:sensitive` | Return the environment values of an application, database, or service, or shared values of the team, a project, an environment, or a server — the token owner must be a team admin or owner; values marked as shown once are never returned. |
| `list_storages` | `read` | List persistent and file storage mounts. Never returns file contents. |

## Change variables and storage

| Tool | Actions |
| --- | --- |
| `manage_env` | `create`, `update`, `bulk_update` (`write`); `delete` (`delete`, confirm). Values are returned only with `read:sensitive`. |
| `manage_shared_env` | Shared variables of the team, a project, an environment, or a server: `create`, `update` (`write`); `delete` (`delete`, confirm). |
| `manage_storage` | `create`, `update`, `set_backup` (`write`); `delete` and `remove_backup` (`delete`, confirm); `run_backup` (`write` and `deploy`, confirm). File content, mounts outside the resource directory, and `stop_during_backup` also need `deploy`. |

- Actions marked **confirm** need `confirm=true` — ask the user before your client sends it.
- `remove_backup` deletes the backup schedule and its local and S3 archives; `run_backup` can stop the resource when the schedule uses `stop_during_backup`.

## Response boundaries

- Task command bodies and supported sensitive fields require `read:sensitive`.
- Environment values are returned only by `get_env_values` (`read:sensitive`, team admin or owner) and never for values marked as shown once.
