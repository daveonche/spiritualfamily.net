# Services › Configuration › Docker Compose

Source: coollabsio/coolify-docs `content/docs/services/configuration/docker-compose.mdx` @ main `7494fb3b`. Canonical reference for `SERVICE_*` magic variables — `rules/applications/builds/docker-compose.md` defers to this table.

## Source vs deployable

- Every Service stores a Compose definition: one-click = copied template, user-defined = entered via **Docker Compose Empty**. Edit under **Configuration > General > Edit Compose File**.
- **Source Compose**: editable, reparsed on save. **Deployable Compose**: generated, read-only — Coolify may add/normalize container names, labels, volume names, networks, environment references, proxy configuration. Troubleshoot: confirm the setting in source, then read the deployable view for the actual Docker Compose input.
- Edit flow: edit source → **Validate** (user-defined only) → **Save changes** → review component cards, env vars, storage, deployable → deploy/restart → verify every component.
- **Save changes** checks the generated file with `docker compose config` on the server. When Docker Compose rejects the file, for example because a service is indented under another service, Coolify does not save it and shows `Docker Compose rejected the file, so Coolify did not save it.` with the error of Docker Compose. Coolify skips the check when the server is not reachable. The services API runs the same check for `docker_compose_raw`.
- Saving reparses; removing/renaming a Compose service changes component identification — back up data and inspect storage names first.

## Removed Compose services

- Removing a Compose service from the definition keeps its component (application or database): its card shows **Not in Compose file** and it does not count in the Service status.
- Coolify keeps the component's settings — re-adding the Compose service under the same name reuses them. To remove the component, delete it in its settings.
- A component removed before Coolify v4.7.0 gets the **Not in Compose file** mark at the next deployment or save of the Service.

## Duplicate components

- Coolify uses one component for each Compose service. Older versions could save a Compose service twice, as an application and as a database — the database then showed `Exited` while its container ran, or showed twice after an image change.
- Coolify uses the component that matches the image, or the one you converted with **Convert to Database** or **Convert to Application**, and marks the other copy with **Not in Compose file**. Delete that copy, then redeploy the Service once to show the correct status.
- An image change does not replace an existing component: a database component keeps its settings and backups, also when its new image is not detected as a database.

## Environment references

- `${DATABASE_URL:?}` = required, deployment blocked while empty; `${LOG_LEVEL:-info}` = initial fallback. Hard-coded values stay in Compose — change them in **Source Compose** (shown for reference only).

## Magic variables — `SERVICE_<TYPE>_<ID>`

| Pattern | Value | Size |
| :--- | :--- | :--- |
| `SERVICE_NAME_<SERVICE>` | Compose service name; auto-created for every service | — |
| `SERVICE_URL_<SERVICE>` / `SERVICE_URL_<SERVICE>_<PORT>` | URL with scheme, routed to the internal port when suffixed | — |
| `SERVICE_FQDN_<SERVICE>` / `SERVICE_FQDN_<SERVICE>_<PORT>` | Hostname without scheme, paired with the URL port routing | — |
| `SERVICE_USER_<ID>` / `SERVICE_LOWERCASEUSER_<ID>` | Random username | 16 chars |
| `SERVICE_PASSWORD_<ID>` / `SERVICE_PASSWORD_64_<ID>` | Random password, no symbols | 32 / 64 |
| `SERVICE_PASSWORDWITHSYMBOLS_<ID>` / `_64_<ID>` | Random password with symbols | 32 / 64 |
| `SERVICE_BASE64_<ID>`, `_32_`, `_64_`, `_128_` | Random alphanumeric, NOT Base64 despite the name | 32 / 64 / 128 |
| `SERVICE_REALBASE64_<ID>`, `_32_`, `_64_`, `_128_` | Base64 of random bytes | 32 / 64 / 128 bytes pre-encoding |
| `SERVICE_HEX_32_` / `_64_` / `_128_<ID>` | Random hex | 32 / 64 / 128 |
| `SERVICE_SUPABASEANON_<ID>` / `SERVICE_SUPABASESERVICE_<ID>` | Supabase JWT `anon` / `service_role`, signed with `SERVICE_PASSWORD_JWT` | JWT |

- Supabase variables are generated only when the Service also defines `SERVICE_PASSWORD_JWT`.
- `<ID>` is ONE token — `SERVICE_PASSWORD_DBPASSWORD`, never `SERVICE_PASSWORD_DB_PASSWORD`. URL/FQDN use the normalized service name (`my-api` → `MY_API`); the final numeric segment is an internal port (`SERVICE_URL_API_3000`).
- The same complete variable name returns the same stored value everywhere; values persist across deployments. Passwords/random values editable under **Environment Variables**; URL/FQDN/name managed from the definition + domain config.

## Domains

- Declare `SERVICE_URL_<SERVICE>[_<PORT>]` on the component needing the domain; a path value appends (`SERVICE_URL_API_3000: /v1`). Alternatively set the component **Domains** field after parsing; review the generated variable after any domain change.

## Storage and health checks are Compose-owned

- Volumes/bind mounts come from the definition; Coolify prefixes managed volume names; the storage view is read-only.
- No standalone health-check page: define `healthcheck:` in Compose or the image; `exclude_from_hc: true` for one-time/optional services.

## Networking

- Components use Compose service names on the Service-specific network; no `ports:` for internal-only components. **Connect To Predefined Network** only for cross-resource communication.

## Update a one-click Service

- The template is copied at creation; Coolify never merges later template changes. Before updating: read release notes + service guide → back up data + test restore → compare current source vs newer template → apply image/variable/mount/migration changes deliberately → save, review deployable, deploy in a maintenance window → verify every component.
- **Pull latest and restart** only pulls tags already stored in Compose; pin production images when upstream offers versioned tags.
