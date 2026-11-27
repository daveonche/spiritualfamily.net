# MCP › Capabilities › Projects

Source: coollabsio/coolify-docs `content/docs/mcp/capabilities/projects.mdx` @ main `4445fa9a`.

## Tools

| Tool | Purpose |
| --- | --- |
| `list_projects` | List projects with UUID, name, and description. |
| `get_project` | Inspect a project, its environments, and resource counts. |
| `get_environment` | Find an environment by name or UUID and return resource summaries. |
| `list_resources` | List applications, services, and databases together. |
| `search_resources` | Fuzzy-search projects, servers, and resources by name, UUID, or domain. |
| `list_tags` | List team-owned tags. |
| `list_resource_tags` | List tags attached to an application, database, or service. |

## Manage projects and tags

| Tool | Actions |
| --- | --- |
| `manage_project` | `create`, `update`, `create_environment`, `update_environment` (`write`); `delete` and `delete_environment` (`delete`, confirm). Only empty projects and environments can be deleted. |
| `manage_tags` | `create`, `update`, `attach` (`write`); `detach` (`delete`); `delete` (`delete`, confirm). |

- Actions marked **confirm** need `confirm=true` — ask the user before your client sends it.
