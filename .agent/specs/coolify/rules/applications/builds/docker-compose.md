# Applications › Builds › Docker Compose

Source: coollabsio/coolify-docs `content/docs/applications/builds/docker-compose.mdx` @ main `7494fb3b`.

## Two resource paths

- Git repo + **Compose** build pack → Application (branch deploys, webhooks, previews).
- **Docker Compose Empty** → user-defined Service; no Git source/webhooks/previews; edit via **Edit Compose File**.
- File located by **Base Directory** + **Docker Compose Location** (relative). Git-based: edit in the repo and reload; rendered **Docker Compose Content** is not the primary copy.
- Compose runs in **Base Directory**: relative paths in the file (e.g. `build.context: ..`) resolve from it, not from the file's own directory. A subdirectory file triggers a warning; if paths are file-relative, use **Use `<directory>` as base directory** (moves the file's directory into Base Directory, keeps the filename in Location).
- A service without `restart:` gets `restart: unless-stopped` (Compose's own default is `no`). One-time containers (migrations, setup tasks): set `restart: "no"` on that service.
- When a build context points outside the repository, deployment stops before the build; the deployment log shows the **Base Directory** and **Docker Compose Location** to set when the paths in the file are relative to the Compose file.

## Include other Compose files

- A Git-based Docker Compose Application can use the top-level `include` element to split the definition into several files.
- Coolify reads the included files from the repository, merges them with `docker compose config`, and saves one Compose file; the parser, validation, and deployment use that merged file, shown in **Docker Compose Content (raw)**.
- Nested includes, `path` lists, `project_directory`, and `env_file` work. Relative paths in an included file (build contexts, bind mounts) point to the folder of that included file.
- Every included file must be in the repository: Coolify rejects absolute paths, paths above the repository root, symlinks, variables in include paths, and remote includes (Git, HTTP, OCI).
- The deployment server needs Docker Compose 2.25 or later. Compose files without `include` are unchanged.

## Domains

- **Domains > Add domain** per HTTP service; include the internal port when ≠ 80 (`https://app.example.com:3000`); public traffic still uses normal HTTP/HTTPS ports.

## Environment variables

- `${VAR}` → empty editable var; `${VAR:-text}` → default when unset **or empty**; `${VAR-text}` → default only when unset; `${VAR:?}` → required, blocks deploy when empty; `${VAR?}` → also required (prefer `:?`).
- Coolify keeps existing values when the definition is reloaded; dashboard edits survive Compose re-parse.
- Defaults may nest: `${PUBLIC_API_URL:-${SERVICE_URL_API}/v1}` — keep braces balanced.
- Reuse one value by referencing the same key across services/fields, including bind-mount sources.
- Shared variables: declare `${VAR}` in Compose, then set its value to `{{environment.VAR}}` under **Environment Variables**.
- Env files from the repository: a Git-based Compose Application passes the `env_file` entries of its services to the containers. A relative path is read from the directory of the Compose file; Coolify adds its own `.env` file after the service env files, so the resource's variables override them. An `env_file` that is not a file in the repository (e.g. a gitignored `.env.local`) is skipped with a warning in the deployment log.
- Variables that Coolify sets (`COOLIFY_RESOURCE_UUID`, `COOLIFY_CONTAINER_NAME`, `COOLIFY_BRANCH`, `COOLIFY_URL`, `COOLIFY_FQDN`): a reference to one of them does not create a resource variable; Docker Compose reads the value from the deployment's `.env` file, also in fields such as a network `name:`. Before Coolify v4.7.7, a reference to `COOLIFY_RESOURCE_UUID` could create a resource variable with an empty value or the network name — delete such a `COOLIFY_RESOURCE_UUID` variable on the **Environment Variables** page, then redeploy.

## Generated (magic) variables — `SERVICE_<TYPE>_<ID>`

- `SERVICE_URL_<ID>` (with scheme) / `SERVICE_FQDN_<ID>` (no scheme): `<ID>` = Compose service name with `-`/`.` → `_`; a final numeric segment is the internal port (`SERVICE_URL_API_3000` → port 3000); assign a path as the value (`SERVICE_URL_API_3000: /v1`).
- Credentials: `SERVICE_USER_*` / `SERVICE_LOWERCASEUSER_*` (16 chars), `SERVICE_PASSWORD_*` (32), `SERVICE_PASSWORD_64_*` (64), `SERVICE_PASSWORDWITHSYMBOLS_*` / `_64_*`, `SERVICE_BASE64_*` / `_32_` / `_64_` / `_128_` (NOT Base64-encoded despite the name), `SERVICE_REALBASE64_*` (real Base64 of random bytes), `SERVICE_HEX_32/64/128_*`.
- Credential `<ID>` must be a single token without underscores (`SERVICE_PASSWORD_DBPASSWORD`, not `SERVICE_PASSWORD_DB_PASSWORD`); ordinary names like `DATABASE_PASSWORD` are not magic.
- The same complete variable name returns the same stored value to every service; values persist and are editable under **Environment Variables** (URL/FQDN managed from domain config).

## Storage

- Compose-owned volumes are read-only under **Persistent Storage**; change them in the Compose file.
- `external: true` volumes keep their declared Docker names.
- Relative bind sources resolve from the resource directory (`../` supported); paths are validated; managed file paths must stay inside it.
- Extensions: a bind without these keys is a directory; `is_directory: false` with no `content:` creates an empty file (add content later on **Persistent Storage**); `content: |` pre-creates a file with content. Repo-sourced bind files need **Preserve repository during deployment** (**General > Build pipeline**).
- Missing file bind source → Docker may create a directory at that path → container fails with `not a directory: unknown`; fix the source and redeploy.
- Variables in short-syntax host paths: the host path can use variables, also in the middle of the path (`${DATA_DIR:-./data}/config:/config`, `/srv/${TENANT_NAME}/uploads:/app/uploads`). It uses the value from **Environment Variables**, or the default of `${VAR:-default}` when the variable has no value; a variable with no value and no default stops the parse with an error that names the variable. Write the container path without variables.
- Upgrade from Coolify v4.7.6 or earlier: older versions ignored variable values in a short-syntax host path (they used the default or made a named Docker volume from a path such as `${DATA}/config:/config`). After the upgrade Coolify keeps the data where it is and logs a warning. A bind mount keeps its saved host path; its **Persistent Storage** entry shows the path the variable gives — **Use the variable path** mounts that path from the next deployment, without copying data. A Docker volume stays in use while its entry exists in **Persistent Storage** (the entry shows the variable path); to use that path, copy the data to it, delete the entry, and redeploy.

## Health checks and networking

- Health checks come from the Compose definition/image (Git-based Compose apps have no standard **Healthcheck** page); `exclude_from_hc: true` for one-time containers (e.g. migrations).
- Coolify creates a resource-specific network; services reach each other by service name + internal port.
- **Advanced > Docker compose > Predefined network** only to reach other resources on the destination; verify prefixed generated names before using them as hostnames. On a predefined network (or one with `name:`/`external: true`), production and previews share one network: a service name (`db`) resolves to the PRODUCTION container even from a preview — use `${SERVICE_NAME_DB}` as the hostname (`db` in production, `db-pr-<id>` in a preview) to reach the same deployment's service; a preview using another service's bare name logs a warning.
- Never publish `ports:` unless the service must be reachable on a host interface — it bypasses domain-based proxy routing.

## Raw mode, labels, build args, commands

- **Advanced > Docker compose > Compose deployment → Raw (deploy file as-is)**: no Coolify modifications; you must supply proxy labels and networking. Normal path auto-adds `coolify.managed=true`, `coolify.applicationId=<id>`, `coolify.type=application`, plus proxy labels.
- Build args: same policy as Dockerfile apps (**Managed manually in Dockerfile**; `SOURCE_COMMIT` excluded by default).
- **Custom Build Command** / **Custom Start Command** replace the Compose commands; Coolify injects compose-file + env-file flags unless the custom command supplies its own; for **Deploy (without cache)** and **Rebuild from scratch every time**, Coolify adds `--no-cache` to the custom build command when it does not have it. Keep paths relative to **Base Directory** and use the parsed definition.
- Network names support interpolation (`${NETWORK:-coolify}`, `${COMPOSE_PROJECT_NAME}_default`); a single-variable network name becomes an editable env var.
