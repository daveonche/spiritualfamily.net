# Applications › Configuration › Environment Variables

Source: coollabsio/coolify-docs `content/docs/applications/configuration/environment-variables.mdx` @ main `7494fb3b`.

## Views

- **Normal view**: one variable at a time (Name, Value, scope, value settings).
- **Developer view**: `.env` format; `#` lines ignored except `# coolify:` flag lines; `# Compose default:` lines are ignored on save; saving creates/updates/removes entries to match and sets the variable order to the line order. As in a `.env` file, spaces around an unquoted value are removed — quote the value to keep spaces, e.g. `GREETING=" hello "`. Locked secrets and multiline values cannot be edited here — use Normal view.
- `# coolify:` flags on the line DIRECTLY above a variable: `literal` (default false), `buildtime` (default true), `runtime` (default true) — bare name = true, or `=true`/`=false`. No line = flags unchanged on save (new variables get the defaults). A blank line, another comment, or a second `# coolify:` line between them, an unknown flag, or a non-boolean value stops the save with an error — nothing changes. No effect above locked/multiline variables. Shown only when flags differ from the defaults.
- Compose apps: an empty variable with a default in the Compose file gets a `# Compose default: <value>` line above it — the default applies while the value is empty; ignored on save.

## Scope

- **Build time** and **Runtime** are independent dropdowns; new variables default to **Available during build (a change needs a rebuild)** and **Available in the container**.
- Sensitive build-time values: **Build secrets → Docker BuildKit secrets** (fallback: plain build arguments, which can remain visible in image metadata). BuildKit mounts are temporary, but a build command can still print a secret or write it to an image file or build artifact; for example, Next.js can embed statically referenced `NEXT_PUBLIC_*` values in browser JavaScript.

## Value types

- **Multiline** for line-break values (keys, certificates, config files). Saved exactly as entered (UI + API), including a trailing newline. For a single-line value, only the line breaks around it are removed: leading and trailing spaces and tabs are kept, and the **Value** field shows a warning when the value starts or ends with a space. Coolify refuses a value with a NUL character on save because a container cannot start with one. Pre-v4.7.0 values lost the trailing newline (e.g. OpenSSH rejects such a private key with `error in libcrypto`) — re-enter and save to restore it.
- **Interpolation → Literal (keep $ characters as-is)** when `$` must stay unchanged; multiline values are already literal.

## References

- Shared variables: `{{environment.DATABASE_URL}}` (team/project/environment/server scopes).
- Secret managers: Doppler, Infisical, HashiCorp Vault via `{{vault.KEY}}`.

## Predefined variables

- `COOLIFY_FQDN`, `COOLIFY_URL`, `COOLIFY_BRANCH`, `COOLIFY_RESOURCE_UUID`, `COOLIFY_CONTAINER_NAME`, `SOURCE_COMMIT`, `PORT` (first exposed port when unset), `HOST` (`0.0.0.0` when unset).
- `SOURCE_COMMIT` excluded from builds by default (cache reuse); **Advanced > Build > Source commit availability → Available during build** to include.
- Reassign to another name: `APP_REVISION=$SOURCE_COMMIT`.

## Docker Compose detection

- `${VAR}` references are shown as app variables; `${VAR:?}` is required — deployment blocked while empty.

## Apply and naming

- Save, then redeploy (build-time values changed) or restart (runtime-only). A change to a variable available during the build needs a new build because it can change the image; the **Changes pending** popover marks such changes, and the **Restart** dialog tells you when a restart builds a new image and why.
- Names: `[A-Za-z_][A-Za-z0-9_.]*`. Invalid runtime-only names deploy with a warning + suggested name; invalid build-time names stop the build.
- Copy button resolves shared-variable and `$SERVICE_*` references; locked variables have no copy button; references to locked shared variables stay references.

## Variable order

- **Environment variable order** sets the order of the list and of the `.env` file that a deployment writes: **Creation order** writes the variables in the order of the **Environment Variables** page (change it in **Developer view**); **Alphabetical** sorts them by name.
- A variable can reference a variable that comes before it in the `.env` file — keep the referenced variable above the variable that uses it.
- Docker Compose applications do not show this setting.

## Lock a variable

- **Lock** + confirm hides the value permanently — nobody can see or copy it in the UI, API, or MCP; there is NO unlock. Change a locked value: enter a new **Value** → **Update variable**; an empty **Value** keeps the current value.

## Environment values in logs

- Owner/Admin setting per resource (applications, services, standalone databases): **Hide all values** (default — all env values redacted) vs **Hide locked values only** (ordinary unlocked values may appear; locked values and recognized secret formats still redacted). Applies to deployment logs, scheduled-task output, copied/downloaded logs, and API/MCP logs — not live streaming, the app's own stored logs, or external drains. Redaction is best effort: unlocked values need ≥8 bytes; avoid writing secrets to logs in the workload. API: `redact_all_env_values_in_logs` (requires team administrator).
