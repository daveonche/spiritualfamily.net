# Deployment and Release Consolidated Rules

Load this file during planning, editing, and final validation to confirm every CI/CD, production release, and Coolify rule is satisfied.

## Critical rules

1. Never use a mutable action reference. Pin full length commit SHAs with a version comment and verify each SHA with `git --no-pager ls-remote` before merging.
2. Never leave workflow `permissions` unset. Use `contents: read` at workflow level with least privilege job overrides.
3. Never hardcode secrets in workflow or repository files. Read secrets from the platform secrets manager.
4. Never include per run values (`github.run_id`) in cache keys, and never use bare `sleep` waits in tests.
5. Never deploy without a verified backup and tested rollback scripts.
6. Never bundle breaking schema changes into one migration, and never retry a failed production migration directly (restore backup, fix, retest on staging, then retry).
7. Never add code changes after the pipeline has verified the build. Any change restarts the full pipeline and staging verification.
8. Never proceed past a performance regression over 20% on a critical path.
9. Never skip the approval pause between staging verification and production deployment, even for solo developers.

## Core CI/CD rules

- **Fast feedback:** Keep the full pipeline under about 15 minutes with tiered tests (fast unit tests under ~2 minutes on every push, integration tests under ~10 minutes on pull requests, comprehensive tests nightly). Every stage needs a clear pass or fail gate.
- **Speed up slow builds in order:** Add dependency caching first (often cuts 50% to 70% of build time), then parallelize sequential test stages.
- **Smoke test first:** A project with no tests gets at least a smoke test before CI setup.
- **Deterministic caching and checkout:** Change cache keys only when cached content changes. Use `fetch-depth: 0` only when full history is genuinely required.
- **Immutable artifacts:** Set `retention-days` where storage cost or compliance matters. Rebuild and reupload bad artifacts instead of patching them.

## Core production release rules

- **Backward compatible migrations:** The previous application version must keep working against the new schema during deployment. Never add a `NOT NULL` column without a default, and never rename or drop in one migration.
- **Quantitative rollback readiness:** Approve measurable triggers before deployment (for routine releases, 2x deviation from trailing 7 day baseline; for first releases, conservative proxy thresholds from staging recalibrated after 48 to 72 hours). Roll back immediately when a trigger fires.
- **Multi service ordering:** Deploy producer first (backward compatible), confirm stability, then deploy consumer. Never deploy both at once.
- **Release window logging:** Tag every log entry with the application version, emit deployment lifecycle events (started, migration completed, health check passed), and alert on any `ERROR` entry with a stack trace during the first hour.

## Coolify integration rules

When the target platform is Coolify, load `.agent/specs/coolify/SKILL.md` via `/read-only`, run its freshness check against `references/source-listing-4.7.6.json`, and load only the matched `rules/` topics on demand:

- **CI builds and deploy triggers:** `rules/applications/sources/github/actions.md`, `rules/applications/sources/github/app.md`, `rules/applications/sources/github/auto-deploy.md`, `rules/applications/sources/github/preview-deploy.md`, `rules/core/automation/deploy-webhooks.md`, `rules/applications/builds/build-from-dockerfile.md`, `rules/applications/builds/docker-compose.md`, `rules/applications/builds/docker-registries.md`.
- **Runtime, routing, and tunnels:** `rules/applications/configuration/health-checks.md`, `rules/applications/configuration/persistent-storage.md`, `rules/applications/configuration/resource-limits.md`, `rules/core/networking/proxy/traefik/load-balancing.md`, `rules/integrations/networking/cloudflare/tunnels/all-resource.md`.
- **Backups and recovery:** `rules/core/backup-and-recovery/instance-backup.md`, `rules/core/backup-and-recovery/instance-restore.md`.
- **Notifications, rollback, and logs:** `rules/core/notifications/events.md`, `rules/mcp/capabilities/deployments.md`, `rules/mcp/capabilities/logs.md`.

## Validation checklist

Before declaring the work complete, verify:

- [ ] Track A or pipeline edits: every `uses` pinned to a full length SHA with a version comment and verified via `git --no-pager ls-remote`
- [ ] Track A or pipeline edits: `actionlint` passes (or PyYAML fallback passed and noted as syntax only), effective `permissions` reviewed, cache keys content derived, no bare sleeps, artifact retention set
- [ ] Track B: strict pipeline sequence verified with mandatory approval pause
- [ ] Track B: deployment strategy selected with health checks, traffic rules, and rollback procedure
- [ ] Track B: migrations backward compatible, backups verified, and rollback scripts tested (or no schema changes recorded)
- [ ] Track B: Coolify freshness check and matched rules applied (when targeting Coolify)
- [ ] Track B: rollback triggers quantitative and approved, staging performance gate passed, runbook saved, and post deployment checks confirmed
