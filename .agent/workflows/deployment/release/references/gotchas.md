# Deployment and Release Gotchas

Load this file before starting `$deployment-release` so you catch common CI/CD, database migration, and Coolify traps early.

## CI/CD pipeline traps

- Mutable action references (`@v4`, `@main`, `@latest`) can move silently to a malicious commit. Pin full length commit SHAs with a version comment.
- Unset `permissions` leaves broad `GITHUB_TOKEN` defaults. Always declare a workflow baseline (`contents: read`) with job overrides.
- Cache keys containing `github.run_id` or other per run values always miss. Derive keys only from cached content.
- `fetch-depth: 0` slows down large repositories. Use it only when full git history is genuinely required.
- `paths-ignore` and `branches-ignore` take precedence over positive filters. Check filter mismatches first when a trigger skips.
- More than about 6 stages on a small project adds unnecessary complexity. Start with build, test, and deploy, then grow incrementally.
- Monorepos without path triggers rebuild unaffected services on every push.
- The PyYAML fallback checks YAML syntax only. It does not catch GitHub Actions schema or semantic errors, so treat a pass as necessary but not sufficient.

## Production rollout and migration traps

- Large table migrations can lock production tables. Use online DDL (such as `CREATE INDEX CONCURRENTLY` or `ALGORITHM=INPLACE`), run outside peak windows, and watch lock duration.
- Peak traffic deployments need a smaller initial canary share and a longer soak window, with the rollback command ready.
- Rolling back after dropping a column breaks the old application version. Always split breaking schema changes across releases (add, backfill, switch, then drop later).
- Feature flags follow the same canary discipline as code cutover. Run staging performance checks with the flag turned on.

## Coolify platform traps

- Instance backups cover Coolify's internal database only, never application data, standalone databases, or persistent volumes. Save `APP_KEY` separately or restores fail.
- Containers are replaceable. Any data written outside a mounted persistent volume disappears on redeploy or removal.
- Changing **Service Name** does not rename Compose services, and parsed storage on **Configuration > Persistent Storages** is read only.
- Notifications require both an enabled channel and selected events. **Send test** checks credentials only, not every selected event.
- Coolify MCP `stop` requires `confirm=true`, list tools return paginated results, `get_env_values` needs `read:sensitive`, and log redaction is best effort.

## Workflow traps

- Editing CI/CD, Docker, Compose, or Coolify files requires loading the matching conventions reference from `.agent/AGENTS.md` first.
- Bracketed items in templates (such as `[filename]`, `<action>`, or `[chosen directory]`) are placeholders. Resolve them from context and never output them literally.
