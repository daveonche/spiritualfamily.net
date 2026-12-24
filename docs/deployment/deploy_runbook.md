# Deploy Runbook

Operational sequence for deploying the production stack — the Coolify
application built from the repository's `compose.yml` — with the mandatory
pre-deploy database backup. Story S1.6 Step 6; reused as the template for
every future upgrade point's backup-then-upgrade-then-verify sequence
(Stories S1.9 and later).

Platform setup (resource creation, environment variables, HTTPS entry
routing, production email) is documented in `docs/deployment/coolify.md`;
this runbook assumes that setup exists and covers the repeatable deploy
sequence only.

## Rules

- Never run a production data operation without a verified backup (Steps 1
  and 2 below).
- Database dumps stay in git-ignored paths — never committed. On the VPS,
  dumps go to `~/sfn-backups/` (outside the repository). Local dumps
  (old-production phpMyAdmin exports) go to the repo root's gitignored
  `tmp/sfn-backups/` (covered by the `/tmp/` gitignore rule) and are
  transferred to the VPS `~/sfn-backups/` before use. The production dump
  is on the order of 110 MB compressed.
- Credentials come from the containers' own environment (injected by the
  platform); no secret is typed on a command line or stored in the
  repository.
- Any `mariadb`/`mariadb-dump` invocation referencing `$MYSQL_ROOT_PASSWORD`
  must be wrapped in `docker exec … sh -c '…'` so the variable resolves
  inside the container — expanded by the host shell it is empty and
  authentication fails (`Access denied … using password: NO`).
- Elgg schema queries: never compose from general knowledge — derive
  tables and columns from the recorded schema delta (the upgrade records
  below) or the installed core source before writing the query. Known:
  since Elgg 3 the per-type entity tables are dropped (`sites_entity`,
  `groups_entity`, `objects_entity`, `users_entity` — each named in the
  schema-delta tables below); entity titles/names live in `*_metadata`
  (`name='title'` — a plugin's ID is the `title` metadata of its
  `subtype='plugin'` object entity, confirmed via `ElggPlugin::getID()`).
- Reading core source: the VPS host has no repository checkout (Coolify
  runs `up` without the cloned repository present), so host-side paths
  like `src/vendor/…` do not exist there. Read container files via
  `docker exec <app container>` using the in-container paths from log
  stack traces (`/var/www/html/vendor/elgg/elgg/…`), or the local dev
  checkout.

## Settings template maintenance (every core pin bump)

`src/elgg-config/settings.php` is the deployed variant of the core's own
`settings.example.php` — re-adopt the template at every `elgg/elgg` pin bump
so the file tracks the core's configuration surface (procedure introduced at
the S1.13 Elgg 7.1.4 hop, replacing the 2.3-era template carried since S1.3):

1. **Back up** the current template into the gitignored backup path
   (`cp src/elgg-config/settings.php tmp/sfn-backups/settings.php.pre-<story>`);
   the committed history is the durable backup.
2. **Diff the examples** — the new vendored template against the previous
   pin's (`git --no-pager diff <prev-pin> -- src/vendor/elgg/elgg/elgg-config/settings.example.php`;
   the per-hop delta is small) and read the new example in full.
3. **Re-apply the deployment wirings onto the new template**: replace every
   `{{placeholder}}` with the container environment variable of the same
   concern (the mapping is recorded inline per section), re-home the active
   overrides (wwwroot pin, debug level, log destination, PHP error baseline,
   emailer transport) into the new template's corresponding sections, and
   carry the example's commented blocks verbatim.
4. **Verify consumed keys before dropping values**: a key absent from the
   example may still be consumed by the core with its own default — grep the
   vendored source
   (`git --no-pager grep -n "<key>" -- src/vendor/elgg/elgg/engine`) and
   record any behavior change in the step report (at 7.1.4:
   `min_password_length` dropped with the template — core default 16 applies,
   up from the 2.3-era 6; `broken_mta` is not consumed by the 7.1.4 core and
   vanished with it).
5. **Run the guard suite** — `ComposeEnvInjectionTest` (settings ↔
   `.env.example` alignment) and `LoggingEnvironmentTest` (log wiring) fail
   CI on a missed wiring, so an unconverted placeholder or a dropped
   environment variable surfaces before deploy, not in production.

## Production topology during the upgrade journey

Two production databases exist until the user-facing cutover completes:

- **Old live production** — `spiritualfamily.net`, shared hosting (no SSH;
  dumps via phpMyAdmin only), Elgg 2.3.17 (pinned baseline, never
  upgraded). This is the **live site real users continue to use**, and its
  database is the **authoritative** data source: content created there is
  not in the VPS database. Until cutover, every "fresh dump of the
  production database" in any story step means this database.
- **VPS production** — `spiritualfamily.online`, the Coolify deployment
  this runbook operates. It is kept in version-sync at every upgrade point
  (REQ-DEPL-4; currently Elgg 7.1.4 since 2026-12-02) but is **not yet
  the live site**. Its data is a snapshot of the old live production (as
  of 2026-11-04) and goes stale between syncs; it is never the dump
  source while the old site remains live.

The cutover (old site retired; VPS becomes the single live production) is
its own future step. Until then, this note governs every dump-source
decision in the upgrade stories and the runbook.

## Legacy ACCESS_FRIENDS data migration (final cutover)

The old live database still stores `access_id = -2` (`ACCESS_FRIENDS`), which
Elgg 7 rejects on entity save/update (`ACCESS_FRIENDS is not a valid access
level. See its documentation in constants.php`, thrown by `ElggEntity`).
Tidypics maps an album's legacy access id to the album owner's
`friends_collection` (falling back to private when the owner has none), so
photo uploads work until the rows are migrated, but any other write to a
`-2` entity still fails. On 2026-12-22 the local copy held 3301 entity rows
(3281 `river_object`, 6 `image`, 4 `tidypics_batch`, 3 `hjwall`,
2 `album`, 2 `file`, 1 `page_top`, 1 `videos`, 1 `page`) and 58 annotation
rows on `-2`; 369 distinct entity owners had no `friends_collection` ACL and
3 owners (36, 32900, 85291) had duplicate `friends_collection` rows.

Run after the final production restore, with a verified backup per Step 1:

1. Check the remaining legacy rows:

   ```bash
   docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" -e "SELECT COUNT(*) AS entities FROM elggjr_entities WHERE access_id = -2; SELECT COUNT(*) AS annotations FROM elggjr_annotations WHERE access_id = -2; SELECT COUNT(*) AS notifications FROM elggjr_site_notifications WHERE access_id = -2;"'
   ```

2. Migrate each owner's entity rows to their `friends_collection` ACL (lowest
   id when duplicates exist), then set any remaining `-2` rows (owners without
   an ACL) to `ACCESS_PRIVATE` (0):

   ```bash
   docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" -e "UPDATE elggjr_entities e JOIN (SELECT owner_guid, MIN(id) AS acl_id FROM elggjr_access_collections WHERE subtype = \"friends_collection\" GROUP BY owner_guid) a ON a.owner_guid = e.owner_guid SET e.access_id = a.acl_id WHERE e.access_id = -2; UPDATE elggjr_entities SET access_id = 0 WHERE access_id = -2;"'
   ```

3. Run the same two UPDATE statements for `elggjr_annotations` (using
   `an.owner_guid` and `an.access_id`):

   ```bash
   docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" -e "UPDATE elggjr_annotations an JOIN (SELECT owner_guid, MIN(id) AS acl_id FROM elggjr_access_collections WHERE subtype = \"friends_collection\" GROUP BY owner_guid) a ON a.owner_guid = an.owner_guid SET an.access_id = a.acl_id WHERE an.access_id = -2; UPDATE elggjr_annotations SET access_id = 0 WHERE access_id = -2;"'
   ```

4. Verify both `-2` counts are 0, and migrate `elggjr_site_notifications`
   the same way if it has rows (it had 0 on the local copy).
   `elggjr_system_log*` archive tables are audit logs and are not migrated.

5. Spot-check a migrated album (e.g. guid 433) in the browser, then upload a
   photo and confirm the image is created without the access-level error.

## Pre-deploy checks

- CI is green on the commit being deployed.
- The commit is pushed, and Coolify's build config points at the
  `production` branch (Base Directory `/`, Docker Compose Location
  `compose.yml`). Branch discipline per `docs/deployment/coolify.md`:
  pushes to `main` never deploy; `production` advances only through this
  runbook's gate.
- Version pins unchanged: `compose.yml` references `mariadb:10.11.18`,
  `sfn/elgg_webserver:8.5.13-composer2`, and `sfn/elgg_cron:3.23.3`, and the
  `docker/app/Dockerfile` digest pins match `docs/baseline/baseline.md`.
  Any intentional bump is its own story step, never a routine deploy.
- Working tree clean: `git --no-pager status`.

## Step 1 — Pre-deploy database backup (mandatory)

**Find the dbm container name** — Coolify appends a
`-<uuid>-<build-timestamp>` suffix to container names:

```bash
DBM=$(docker ps --format '{{.Names}}' | grep '^dbm-' | head -n 1)
```

**Take the dump** — executed inside the dbm container, so the root
credentials come from the container's own `MYSQL_ROOT_PASSWORD` and
`MYSQL_DATABASE` environment variables and never appear on the host command
line. `--single-transaction` dumps a consistent InnoDB snapshot without
locking out the running site:

```bash
mkdir -p ~/sfn-backups && docker exec "$DBM" sh -c 'mariadb-dump -u root -p"$MYSQL_ROOT_PASSWORD" --single-transaction "$MYSQL_DATABASE"' | gzip > ~/sfn-backups/sfn-elgg-$(date +%Y%m%dT%H%M%S).sql.gz
```

The `mariadb-dump` "Using a password … insecure" warning on stderr is
expected and harmless.

**Verify the dump file** — non-zero size (expect on the order of 110 MB
compressed) and intact gzip:

```bash
ls -lh ~/sfn-backups/ && gzip -t ~/sfn-backups/sfn-elgg-*.sql.gz && echo OK
```

## Step 2 — Backup restorability check

Restore the Step 1 dump into a scratch database on the same dbm service —
the same procedure as the migration-readiness check recorded in
`docs/baseline/baseline.md` (Production Dump Restore Verification). The
live database is not touched.

Before the Step 7 migration the production database is empty, so its dump
restores 0 tables — expected, and not a failure. The pre-migration
restorability gate is the S1.3 production-dump restore check (recorded in
`docs/baseline/baseline.md`); from the first post-migration deploy onward,
this check must show the full schema — table count equal to the dump's
`CREATE TABLE` count, derived per the check below.

Native `mariadb-dump` output contains no `CREATE DATABASE`/`USE` redirect
lines, but the phpMyAdmin-exported production dump does (baseline finding):
strip them unconditionally so the procedure is safe for either dump source,
then import. The import is timed: its duration is a verification-record
figure (per `AGENTS.md`, Duration Capture — the runner may be dash, so bash
wraps the pipeline; nested `sh -c '…'` quotes need the `'\''` escape; the
`DBM="$DBM"` prefix re-exports the container name into the wrapper's
environment).

```bash
docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" -e "CREATE DATABASE backup_verify"'
```

```bash
DBM="$DBM" bash -o pipefail -c 'time gunzip -c "$(ls -t ~/sfn-backups/sfn-elgg-*.sql.gz | head -n 1)" | grep -vE '\''^(CREATE DATABASE|USE )'\'' | docker exec -i "$DBM" sh -c '\''mariadb -u root -p"$MYSQL_ROOT_PASSWORD" backup_verify'\'''
```

Confirm the scratch database holds the full schema — the table count must
equal the dump's own `CREATE TABLE` statement count. Derive the expected
figure from the dump instead of assuming a fixed number: it grows as the
live site's monthly system_log archive rotations add tables (38 as of the
2026-11-04 pre-upgrade dump, up from 36 in the October records) —
`gunzip -c <dump>.sql.gz | grep -c '^CREATE TABLE'`:

```bash
docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" -e "SELECT COUNT(*) AS table_count FROM information_schema.tables WHERE table_schema = \"backup_verify\""'
```

Drop the scratch database:

```bash
docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" -e "DROP DATABASE backup_verify"'
```

If the import errors or the table count is wrong, **stop** — do not deploy.
Fix the backup first.

## Step 3 — Deploy

1. Fast-forward the `production` branch to the deploy commit —
   `git push origin main:production` (the branch Coolify's build config
   tracks; a `main`-only push never deploys). A non-fast-forward
   rejection means `production` has diverged from `main` — stop and
   reconcile before deploying.
2. In Coolify, open the application and select **Deploy**. This rebuilds
   both images from the committed `compose.yml` and Dockerfiles at the
   pinned commit and restarts the stack.
3. Services start in dependency order: dbm first (its compose healthcheck
   must pass), then app, then cron.
4. Confirm the new containers are up:

```bash
docker ps --format 'table {{.Names}}\t{{.Status}}'
```

## Step 4 — Production database migration (first deployment only)

Restore the production dump into the deployed dbm service's production
database — the same strip-and-import procedure as Step 2, targeting the
production database name instead of the scratch database. The dump source
is the phpMyAdmin-exported production dump (exported locally into the
repo root's gitignored `tmp/sfn-backups/`, then transferred to the VPS
`~/sfn-backups/`; see `docs/baseline/baseline.md`, Production Dump
Restore Verification).

```bash
gunzip -c <production dump>.sql.gz | grep -vE '^(CREATE DATABASE|USE )' | docker exec -i "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"'
```

Confirm the production schema holds the full dump — table count equal to
the dump's `CREATE TABLE` count (derived per Step 2):

```bash
docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" -e "SELECT COUNT(*) AS table_count FROM information_schema.tables WHERE table_schema = \"$MYSQL_DATABASE\""'
```

Then run the baseline-sync comparison queries and record the figures in
`docs/baseline/baseline.md` (Production Database Migration section): the
datalists `version`/`installed` values, the site row, and the entity-type
counts, compared against the baseline inventory:

```bash
docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" -e "SELECT COUNT(*) AS table_count FROM information_schema.tables WHERE table_schema = \"$MYSQL_DATABASE\"; SELECT name, value FROM elggjr_datalists WHERE name IN (\"version\",\"installed\"); SELECT guid, name, url FROM elggjr_sites_entity; SELECT type, COUNT(*) AS entity_count FROM elggjr_entities GROUP BY type ORDER BY type;"'
```

If any exact-match check fails, **stop** — do not proceed to post-deploy
verification; restore the Step 1 backup per Rollback and investigate.

## Step 5 — Post-deploy verification

- [ ] All three containers running (app, dbm, cron)
- [ ] Pinned versions match the baseline: `php -v` → 8.5.13 in the app
  container, `mariadbd --version` → 10.11.18-MariaDB in dbm,
  `/etc/alpine-release` → 3.23.3 in cron
- [ ] `https://<production domain>` loads with a valid certificate and no
  warnings
- [ ] Login works and the administration area is reachable
- [ ] Site content present — the migrated production data is intact
- [ ] Cron log shows scheduled execution (`docker logs <cron container>`)
- [ ] A triggered email is delivered through the production relay (the
  `mail()` trigger in `docs/deployment/coolify.md`, Production email)

## Rollback

- Application-only problem (no data changed): redeploy the prior build in
  Coolify (redeploy the previous commit).
- Database needs reverting: take a fresh backup of the current state first
  (Step 1), then restore the Step 1 backup into the production database —
  strip the `CREATE DATABASE`/`USE` lines as in Step 2 and import into the
  production database name. This replaces live data; only do it when the
  current state is already captured in the fresh backup:

```bash
gunzip -c ~/sfn-backups/sfn-elgg-<timestamp>.sql.gz | grep -vE '^(CREATE DATABASE|USE )' | docker exec -i "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"'
```

## Step 6 — Clean re-deploy (reproducibility verification)

One-time verification for Story S1.6 Step 8: the stack is torn down and
re-deployed from the repository alone, then compared against the prior
deployment. Reused whenever reproducibility needs re-proving.

**Tear down** — delete the Coolify application resource entirely (full
re-creation, the strongest "repository alone" proof). The persistent
volumes (`fs-dbmdata`, `fs-dataroot`, `fs-cacheroot`) are instance-level
resources and survive the deletion — the migrated production data is not
touched; decline any "delete volumes" option the delete confirmation
offers. Record the current platform settings first (environment variables
per `docs/deployment/coolify.md`, Domains entry) so the re-created
application can be configured identically, and record the host volume
names — Compose prefixes named volumes with the application's UUID (the
Compose project name), so the names carry the old application's UUID:

```bash
docker volume ls --format '{{.Name}}' | grep -E 'fs-(dbmdata|dataroot|cacheroot)'
```

**Re-create and deploy** — follow `docs/deployment/coolify.md` from
"Create the application": Git-repository application, Docker Compose build
strategy (Base Directory `/`, Docker Compose Location `compose.yml`), the
recorded environment variables (secrets from the platform settings, never
re-typed from anywhere else), and the Domains entry. Before deploying,
re-attach the recorded volumes: the re-created application has a new UUID,
so Compose expects `<new-uuid>_fs-dbmdata` and siblings. Docker has no
volume rename — recreate each volume under the new prefix and copy the
data across with a helper container while the stack is stopped (`cp -a`
preserves ownership; each command prints both sides' file counts and byte
totals, which must match; the originals stay untouched until post-deploy
verification passes):

```bash
docker volume create <new-uuid>_fs-dbmdata
docker volume create <new-uuid>_fs-dataroot
docker volume create <new-uuid>_fs-cacheroot
docker run --rm -v <old-prefix>_fs-dbmdata:/from -v <new-uuid>_fs-dbmdata:/to alpine:3.23.3 sh -c 'cp -a /from/. /to/ && echo "from: $(find /from -type f | wc -l) files, $(du -sb /from | cut -f1) bytes" && echo "to: $(find /to -type f | wc -l) files, $(du -sb /to | cut -f1) bytes"'
docker run --rm -v <old-prefix>_fs-dataroot:/from -v <new-uuid>_fs-dataroot:/to alpine:3.23.3 sh -c 'cp -a /from/. /to/ && echo "from: $(find /from -type f | wc -l) files, $(du -sb /from | cut -f1) bytes" && echo "to: $(find /to -type f | wc -l) files, $(du -sb /to | cut -f1) bytes"'
docker run --rm -v <old-prefix>_fs-cacheroot:/from -v <new-uuid>_fs-cacheroot:/to alpine:3.23.3 sh -c 'cp -a /from/. /to/ && echo "from: $(find /from -type f | wc -l) files, $(du -sb /from | cut -f1) bytes" && echo "to: $(find /to -type f | wc -l) files, $(du -sb /to | cut -f1) bytes"'
```

The copy must happen before the first start: if the new stack starts on an
empty `fs-dbmdata`, MariaDB initializes a fresh database there and the
migrated data is orphaned. If the new stack was already started once
(premature deploy), its fresh volumes exist and `fs-dbmdata` was
initialized — stop the stack, remove its containers, delete the three
`<new-uuid>_fs-…` volumes (verify the prefix against the volume listing
before deleting), recreate them empty, and copy as above. Then deploy.

**Update the site URL in the database** — the site entity's stored URL is
the production domain; it was changed from `https://spiritualfamily.net/`
to `https://spiritualfamily.online/` at this re-deploy (deliberate change,
recorded in `docs/baseline/baseline.md`). `$CONFIG->wwwroot` is
overwritten from the database on every boot, so this single update covers
it:

```bash
docker exec "$DBM" sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" -e "UPDATE elggjr_sites_entity SET url = \"https://spiritualfamily.online/\" WHERE guid = 1"'
```

**Compare against the prior deployment** — everything must be identical
except the recorded site-URL change:

- Versions: `php -v` → 7.4.27, `mariadbd --version` →
  `10.11.18-MariaDB-ubu2204`, `/etc/alpine-release` → 3.23.3; image tags
  `sfn/elgg_webserver:7.4-composer2`, `mariadb:10.11.18`,
  `sfn/elgg_cron:3.23.3`; no floating tags.
- Configuration: the environment-variable walk matches the Step 3 record
  in `docs/baseline/baseline.md`; build config Base Directory `/`,
  Docker Compose Location `compose.yml`.
- Data intact: 36 tables, datalists `version`/`installed` unchanged, site
  row GUID 1 (URL now `https://spiritualfamily.online/`), entity counts
  unchanged.
- Site loads at `https://spiritualfamily.online/` with a valid certificate.

Record the result in `docs/baseline/baseline.md` (Production Re-Deploy
Reproducibility section) and add a Run log row below.

## Elgg major-version upgrade sequence (S1.9 record)

Story S1.9 Step 5 executed the first sequential hop (Elgg 2.3.17 →
3.3.25) locally against the restored production copy. Recorded here as
the reusable template for every future upgrade point; the production
deploy at the upgrade point additionally follows Steps 1–5 above
(backup, restorability, deploy, data migration, verification).

Production parity confirmation (S1.9 Step 2): before any upgrade work,
production was confirmed installed and serving the working pinned Elgg
2.3.17 baseline — front page over HTTPS, admin login working, core
pages rendering — with the stack matching the pinned versions (the
2026-10-20 deployment version cross-check and the 2026-10-22 clean
re-deploy verification, both recorded in `docs/baseline/baseline.md`).

Pre-upgrade backup for this upgrade point (S1.9 Step 7, taken
2026-11-04): the authoritative data still lives on the old production
site (live, shared hosting, no SSH), so the backup was exported there via
phpMyAdmin — `sdb-74_hosting_stackcp_net.sql.gz`, 120,873,040 bytes,
gzip-integrity verified — into the repo's gitignored `tmp/sfn-backups/`,
then transferred to the VPS `~/sfn-backups/`. Restorability verified on
the dbm scratch database `backup_verify`: 38 tables, count and names
matching the dump's 38 `CREATE TABLE` statements (the two beyond the
recorded 36 are the system_log archive tables of 2026-09-30 and
2026-11-01). This dump is the Step 8 rollback point and data-sync source;
retain it until the production upgrade is confirmed successful. The Run
log row is added at the production deploy.

1. **Pin the target** — declare the exact `elgg/elgg` version in
   `src/composer.json` and regenerate the lock (per
   `docs/dependencies/S1.9-dependencies.md`), then rebuild the local
   stack at the pinned pair. The PHP pin does not move for a 2.3 → 3.x
   hop (verify the constraint via `composer show -a elgg/elgg <version>`).
2. **Run the official routine in the browser** — `upgrade.php` on the
   local vhost. The CLI alternative (`elgg-cli upgrade async`) was ruled
   out for this stack: the CLI image has no mysql transport, so the web
   path is the reproducible one.
3. **Remediate boot blockers one at a time**, re-running `upgrade.php`
   after each fix, in the order observed here:
   - `extension=pdo_mysql` missing — the repo `docker/app/php/extensions.ini`
     overwrites the base image's conf.d copy, which carried the
     extension lines; Elgg 3 talks to MySQL only through PDO, so without
     it the site cannot connect. Commit `d309071`.
   - `.htaccess` rewrite `index.php?__elgg_uri=$1` → `index.php`
     (Elgg 3 rewrite requirement, official upgrade notes). Commit
     `a902e1f`.
   - Remove stale Elgg 2.3 plugin copies from `src/mod/` — every plugin
     bundled with the new core ships under `vendor/` instead, and a
     stale local copy calling a removed API fatals every boot (observed:
     `blog` → `Call to undefined function elgg_register_library()`).
     Verify the vendor bundle with
     `ls src/vendor/elgg/elgg/mod | sort` before deleting. Third-party
     plugins in `mod/` go with them, with their data migration recorded
     as follow-up work (here: `amap_coverphoto` → Elgg 3 native `cover`
     icon type, pending).
   - `extension=gd` missing — Elgg 3 renders entity icons through
     Imagine's Gd driver (`Gd not installed` fatal while `gd.so` sat
     unloaded in `extension_dir`); same overwriting-ini cause as
     pdo_mysql. Verify loaded after rebuild with
     `… exec -T app php -m | grep -i gd`. Commit `b4f7cb7`.
   - Keep the `src/mod/` directory itself (recreated empty in commit
     `7953d27` after the cleanup above had removed it with its
     contents): it is the only scan root Elgg resolves plugin entities
     against — `plugins_path` defaults to `Paths::project() . 'mod/'`
     (`ServiceProvider.php`), and `ElggPlugin::getPath()` computes
     `plugins_path . <id>` at runtime; nothing is stored per entity —
     and it is the destination for manually installed plugins
     (Story S1.14). Elgg 3.3 discovers plugins only under `plugins_path`;
     the vendor bundle (`src/vendor/elgg/elgg/mod/`) is never scanned in
     the elgg-as-composer-dependency layout, so bridge every bundled
     plugin into the scan root with a relative symlink
     (`mod/<id> -> ../vendor/elgg/elgg/mod/<id>`; relative so one link
     resolves both inside the container and in the host checkout, and
     composer regeneration of `vendor/` never breaks it). Deleting
     `mod/` leaves every plugin entity enabled-but-invalid ("Missing
     ElggPluginPackage", cannot activate): `generateEntities()`
     early-returns on an empty/missing scan dir before its disable
     loop, so the system can neither regenerate nor even disable the
     orphans.
   - Delete legacy scan-artifact plugin entities once the scan root is
     populated: plugin entities whose ID is an Elgg package
     subdirectory, not a plugin (`actions`, `classes`, `install`,
     `languages`, `lib`, `screenshots`, `vendor`, `views` — one batch
     created 2021-03-14 by a scan run against an unpacked Elgg source
     tree on the pre-container host — plus `disabled`, 2023-09-20).
     SQL-delete each GUID across `*_metadata`, `*_private_settings`,
     `*_annotations`, and `*_entity_relationships`, then `*_entities`
     (children first). Dropped third-party plugin entities are NOT
     deleted: with the scan root populated, `generateEntities()`'s
     disable loop disables them while preserving their settings (the
     core's own rule: "don't delete the entities because they hold
     settings"), keeping the recorded data migrations (e.g.
     `amap_coverphoto` → `cover`) possible. The `config` table's `path`
     row still holds the pre-container host path; it is inert at
     runtime (only `ElggInstaller` reads it) and is left in place.
4. **If an async upgrade fails on MariaDB ≥ 10.3** ("Failure to set
   'innodb_large_prefix'"): the variable was removed in MariaDB 10.3 and
   is always on in 10.11. Elgg's `AlterDatabaseToMultiByteCharset`
   upgrade probes it with `SHOW GLOBAL VARIABLES`, misreads the empty
   result as OFF, runs `SET GLOBAL innodb_large_prefix = 'ON'` which
   throws, and returns before any ALTER executes — so the conversion
   never happened. Reproduce the class's SQL manually as root on the dbm
   container (`ALTER DATABASE … utf8mb4` plus per-table
   `ROW_FORMAT=DYNAMIC` / `CONVERT TO CHARACTER SET utf8mb4` with the
   class's index drop/re-add for its 16 target tables; scratch scripts
   commit `8a5e563`, files removed from tracking after use). Check
   completeness with
   `SELECT table_name, table_collation FROM information_schema.tables
   WHERE table_schema = DATABASE()` — all 16 must read
   `utf8mb4_general_ci`; the vendor upgrade then resolves itself via its
   own `shouldBeSkipped()` and disappears from the pending list.
5. **Complete all remaining pending upgrades** in the admin area
   (asynchronous data migrations) and confirm the pending list is empty
   and error-free before declaring the step verified.
6. **Record** verification figures and follow-up work (dropped-plugin
   data migrations) in the step report and `docs/baseline/baseline.md`
   as applicable; the Run log row below is added at the production
   deploy, not the local upgrade run. The production post-upgrade
   verification (S1.9 Step 9, 2026-11-06) followed the deploy: admin
   login + dashboard confirmed; representative core pages — front
   page, activity, blog listing + post, group, profile, file, page,
   discussion — all rendering; the app log captured to
   `.log/production-app.log` with 0 fatal-marker matches (container
   `app-z7fqpfbtv8s4uu8rbbvlt98v-20261105T224651`) — mirroring the
   local Step 6 verification with no divergence.

## Elgg major-version upgrade sequence (S1.10 record)

Story S1.10 Step 5 executed the second sequential hop (Elgg 3.3.25 →
4.3.10) locally against the restored production copy — as a **two-hop
run**, because the restored copy is 2.3-era data (datalists
`version=2016092300`) and Elgg upgrades one major version at a time. The
pattern is reusable at every future upgrade point whose restored copy lags
the pinned target by more than one major version; the production deploy at
the upgrade point additionally follows Steps 1–5 above, and the Run log
row is added at the production deploy, not the local upgrade run.

**Hop A — temporary rebuild at the previous pin.** Swap the pin surfaces
(`src/composer.json`, `src/composer.lock`, `src/vendor/`, `src/mod/`) to
the previous pin's commit, run `upgrade.php`, then restore HEAD for Hop B;
HEAD never moves. Locate the source commit with
`git --no-pager log --oneline -- src/composer.json` and pick the one
holding both the composer pin and a complete tracked vendor tree (here
`b84b6e1` — `src/vendor/` was untracked during the S1.9 composer work, so
the pin commit alone is not enough). The swap's three failure traps and
verification gates are recorded in `AGENTS.md` (Working-tree version
swaps): container-root removal of root-owned vendor files before any
host-side `rm -rf`, `git reset <commit> -- <paths>` to clear the stale
index entries a `git checkout <commit> -- <path>` leaves behind, and the
empty-`status` / matching-file-counts / container-probe gate. Clear the
cache volume after the swap and pause cron across both hops; never touch
the dataroot — the filestore lives there. Two deviations from the S1.9
shape, both deliberate: no app image rebuild (the dev bind mounts serve
the swapped tree live and the PHP pin is identical across both hops), and
no site-URL alignment (the local `ELGG_WWWROOT` pin governs URL
generation, so the copy's `.net` site URL stays inert).

**Expected schema delta, 2.3 → 3.x — verify against a recorded
expectation, never re-derive it.** The dump's 38 tables become 30: Elgg
3's schema consolidation drops 8 tables, each named in the core's own
migration list (`src/vendor/elgg/elgg/engine/schema/migrations/`):

| Dropped table | Migrating migration |
| :--- | :--- |
| `datalists` | `20170728020000_migrate_datalists_to_config.php` — values into `config`, then the table is dropped |
| `metastrings` | `20170728030000_denormalize_metastrings.php` |
| `geocode_cache` | `20170808084728_drop_geocode_cache.php` |
| `sites_entity` | `20171006111953_drop_sites_entity_table.php` |
| `groups_entity` | `20171006131622_drop_groups_entity_table.php` |
| `objects_entity` | `20171009115032_drop_objects_entity_table.php` |
| `users_entity` | `20171010095648_drop_users_entity_table.php` |
| `entity_subtypes` | `20171021111059_denormalize_entity_subtypes.php` |

Data-survival checks after the hop: entity count preserved (88330 → 88343
here — growth from the run, zero loss); `config` holds the migrated values
(`installed`, `processed_upgrades`, `simplecache_enabled`, serialized);
`version` is absent from `config` **by design** — the migration excludes
it, and Elgg 3 tracks schema state in the `migrations` table instead (44
rows, one per shipped migration file).

**Standard verification — diff the dump's table list against the
post-upgrade list.** Derive both lists and compare, so every dropped or
added table is classified against the core's migration list before any
remediation is attempted:

```bash
mkdir -p .log && gunzip -c tmp/sfn-backups/<dump>.sql.gz | grep -oE '^CREATE TABLE `[A-Za-z0-9_]+`' | sort | tee .log/dump-tables.txt
docker compose -f compose.yml -f compose.dev.yml exec -T dbm sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" -e "SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() ORDER BY table_name"'
```

**Blockers.** The MariaDB ≥ 10.3 `innodb_large_prefix` charset-conversion
failure recurred on this fresh 2.3-era copy exactly as recorded (S1.9
record item 4). The scratch scripts were recovered from their commit
(`git --no-pager show 8a5e563:.mb4-check.sql` and
`git --no-pager show 8a5e563:.mb4-convert.sql` — committed, then removed
from tracking after use) and piped to root mariadb on the dbm container:
all 16 target tables → `utf8mb4_general_ci` in 4m55.7s, after which the
vendor upgrade resolved via its own `shouldBeSkipped()` and left the
pending list. Duration-capture gotcha: the command runner is dash, where
the bash builtin `time` does not exist — a bare `time` fails with
`/bin/sh: 1: time: not found` and the pipeline never executes; wrap the
command in `bash -c` (`AGENTS.md`, Duration capture).

**Hop B — restore the HEAD pin and run the target hop.** Restore the pin
surfaces from HEAD (with the `git reset` index cleanup), clear the cache
volume, and run `upgrade.php` again. Observed on this copy: the routine
ran to completion including all pending upgrades, with no new blockers.
Record the 3.x → 4.x schema delta with the same dump-vs-post-upgrade diff
so the next upgrade point (S1.11) verifies against a recorded expectation.

**Production deploy (S1.10 Steps 8–10, 2026-11-16).** The deploy followed
Steps 1–5 above (Run log row below). Recorded here in execution order:

- **Step 2 parity baseline.** Production parity for this upgrade point is
  the 2026-11-06 S1.9 Step 9 post-upgrade verification (S1.9 record above;
  `docs/baseline/baseline.md`, Production Upgrade): production serving the
  pinned 3.3.25 — admin login + dashboard, representative core pages, test
  email through the production relay, pins unchanged, 0 fatals. That
  verified state is the parity confirmation; no separate S1.10 walk was
  performed.
- **Ghost-plugin storm classification** (deploy-day log capture,
  `.log/production-app.log`): 4981 ELGG.ERROR lines, all
  `Cannot include elgg-plugin.php` — 2490 for `diagnostics` (guid 9) +
  2491 for `notifications` (guid 25), zero non-storm errors. Bounded
  12:36:07–13:26:57 UTC: the boot path (`activateEntities`) fired until
  the 13:15:34 disable remediation; the upgrade run's `Upgrade\Locator`
  path re-fired it once per ghost plugin at 13:26:57 (the Locator scans
  disabled entities too — `getStaticConfig()` on each located plugin).
  Nothing after 13:26:57. The pre-deploy "verified 0 errors in a 5m
  window" was a browsing-only window, which never touches the Locator
  path — consistent with this record, not contradicted by it.
- **Ghost-plugin auto-removal.** Post-upgrade, both ghost entities are
  absent (guid 9/25 not in `elggjr_entities`); the admin dashboard showed
  a removal notification after the `/upgrade.php` run; nothing was
  deleted manually — system-initiated. The installed core's
  `generateEntities()` deletes unloadable plugin entities ("if the ID is
  wrong, delete the plugin because we can never load it" →
  `$plugin->delete()`); the exact code path for guid 9/25 is unestablished,
  the end state is verified: entities absent, the 30-plugin enabled
  inventory intact (incl. `activity`/`friends`/`friends_collections`/
  `system_log` at g97002–97005), disabled legacy plugins preserved with
  their settings.
- **Step 10 post-upgrade verification (2026-11-16).** Admin login +
  dashboard confirmed; representative core pages — front page, Activity,
  Blog listing + post, group, profile, File, Page, discussion — all
  rendering; log capture 0 PHP Fatal/Parse and 0 ELGG.CRITICAL —
  mirroring the S1.9 record's verification shape.
- **For the next upgrade point (S1.11).** Expect the Locator-path storm
  re-fire at the upgrade run while disabled/ghost plugin entities remain —
  do not chase it; classify it (per-plugin counts + last timestamps) and
  verify the dropped/ghost entities' end state (absent vs disabled) after
  the run. Compose Elgg schema queries only from the recorded schema
  delta or the installed core source (Rules above).

## Elgg major-version upgrade sequence (S1.11 record)

Story S1.11 Step 9 executed the third sequential hop (Elgg 4.3.10 → 5.1.12)
on production on PHP 8.2.21 — the first runtime move since the baseline
(Coolify `PHP_VERSION` 7.4 → 8.2 set before the deploy; a stale value
rebuilds the 7.4 image, the same override-beats-`.env` gotcha caught at the
Step 3 local rebuild). The production deploy followed Steps 1–5 above; the
Run log row is added at the deploy. Recorded in execution order:

- **Move Files blocker (the hop's defining issue).** The file plugin's
  async `MoveFiles` upgrade (3403 items) generates a master icon per image
  via Imagine/Gd; the base image's 128M limit fataled every batch
  (`Allowed memory size … Gd/Image.php`), leaving the counter at 0/3403
  with Elgg's generic AJAX-error message. Remediated with a repo ini
  override (`docker/app/php/limits.ini`, commits `ae919fe`/`ddcd7bbe`/
  `87b34fe9`): `memory_limit` 128M → 512M → **1024M** (one ~50–64 MP image
  holds two ~192 MB buffers during the icon-size sequence),
  `max_execution_time` 30s → 120s (0 timeout fatals observed), with the
  composer CLI wrapper pinning `max_execution_time=0` back for composer
  runs only. Permanent production headroom — the S1.13 fresh-restore hop
  re-runs this migration chain against 2.3-era image data. Host context:
  kernel `free -m` 15835 MB total / ~8 GB available (provider panel reports
  12 GB — discrepancy unresolved, hosting-side); swap 17 MB.
- **Embed ghost-plugin storm — classified, not chased** (per the S1.10
  guidance): 696 ELGG.ERROR lines, all `embed` (guid 11 — dropped in S1.4,
  entity still enabled), boot path (`activateEntities`, from 20:09:09) then
  the Locator path (`UpgradeController → generateEntities → deactivate`,
  last 20:17:41), nothing after. End state verified absent on the redeploy
  boot (0 lines) — the upgrade run retired the ghost, the S1.10 pattern.
- **Schema delta, 4 → 5 — recorded expectation for S1.12:** 32 → 31 tables;
  `elggjr_private_settings` dropped by the core's own
  `20220825064811_merge_private_settings_in_metadata.php` (rows merged into
  `*_metadata`); `elggjr_migrations` 52 → 54 (= shipped migration files).
  The dump-vs-post-upgrade table diff (runbook pattern) classified one
  collation artifact (access_collections sort-order swap) before the real
  delta.
- **Icon remediation.** The interrupted 128M/512M-era icon runs left 10
  zero-byte `icons/icon/master.jpg` files; MoveFiles sets its
  `_elgg_file_migrated` marker after icon generation, so re-runs took the
  old-file-missing branch and marked entities migrated without
  regenerating — and the on-demand icon handler does not rebuild a missing
  master from the source. Fix: delete the 10 zero-byte masters, then
  regenerate via a scratch script (`deleteIcon()` +
  `saveIconFromElggFile()`, the upload action's own calls) run as www-data
  with ignore access (5 of the 10 are access-restricted and invisible to a
  guest-context CLI). Verified: all 10 masters non-zero, thumbnails render.
- **Site email stale (mail broken until fixed).** Elgg 5's mail path sends
  with the site email as envelope-from; the setting still carried
  `site@spiritualfamily.net` (old-domain data), and the StackCP relay
  rejects it (550 "Please send as noreply@spiritualfamily.online") —
  surfacing as `Unable to send mail` ELGG.CRITICAL on bot-triggered
  validation emails. Fixed by updating the site entity's `email` metadata
  (guid 1) to `noreply@spiritualfamily.online`; Elgg-native send verified
  via a password-reset email. The manual `-f` trigger of 2026-10-20 had
  masked this: it passed the envelope-from explicitly, Elgg's native path
  was never exercised until now.
- **Known orphans (data-level, deferred to S1.13):** the VPS dataroot was
  transferred from the old host ~2026-10-21 and never re-synced — old-site
  uploads after that date exist as DB rows without file data (observed:
  guid 96926, uploaded 2026-10-24). **The S1.13 fresh restore must include
  a fresh dataroot transfer from the old host**, not only the database
  dump. CKEditor-embedded `/photos/...` URLs 404 on the VPS until tidypics
  arrives (S1.14 manual install); absolute `.net` embed URLs keep serving
  from the old site until cutover, then need a content rewrite.
- **Step 10 post-upgrade verification (2026-11-18).** Admin login + core
  pages render; 0 PHP Fatal/Parse and 0 new ELGG.CRITICAL after the mail
  fix (the 4 CRITICAL lines are the classified bot-triggered relay
  rejections, pre-fix); file thumbnails + download button verified; pins
  unchanged (MariaDB 10.11.18 / alpine 3.23.3; PHP now 8.2.21).
- **Database-copy reuse (step-specific deviation).** The local upgrade
  ran against the verified database copy reused from the previous
  upgrade steps — no fresh production restore at this step (per the
  sprint story; the fresh, updated restore from the live production
  database is deferred to S1.13). Production was upgraded in place, so
  its data remained the 2026-11-04 old-live snapshot throughout this
  hop; the S1.13 fresh restore (database + dataroot) replaces it.
- **Image rebuild per ini change.** The `docker/app/php/` ini overrides
  are baked into the app image (the production definition carries no
  bind mounts), so each `limits.ini` change (128M → 512M → 1024M)
  required a commit + Coolify rebuild/redeploy — why the deploy
  converged over three commits (`0e068977` → `ddcd7bbe` → `87b34fe9`).
- **For the next upgrade point (S1.12).** Verify the schema delta
  against the recorded 4 → 5 expectation above (31 tables;
  `elggjr_migrations` 54 = shipped files) with the dump-vs-post-upgrade
  diff; compose Elgg schema queries only from the recorded delta or the
  installed core source (Rules above). Expect a possible Locator-path
  storm re-fire for the remaining disabled dropped-plugin entities —
  classify it (per-plugin counts + last timestamps), do not chase it;
  verify end states after the run. Pause cron across the upgrade
  window, restart after. Check for stale `PHP_VERSION` overrides before
  any rebuild. The `limits.ini` 1024M headroom is permanent — no ini
  change expected unless a new migration needs more. S1.13 (not S1.12)
  owns the fresh database + dataroot restore from the old host.
  Carry-forward: the 4.1 commentable deprecation warnings
  (`hjwall`/`campaign`/`album`) flagged at S1.10 for S1.11 have no
  classification in this record — re-check them at S1.12.

## Elgg major-version upgrade sequence (S1.12 record)

Story S1.12 Step 9 executed the fourth sequential hop (Elgg 5.1.12 →
6.3.10) on production on PHP 8.2.21 — the first hop with an unchanged
runtime pin (the S1.11 move to 8.2.21 carries forward; `PHP_VERSION=8.2`
confirmed in the Coolify settings before the deploy). The production
deploy followed Steps 1–5 above; the Run log row is added at the deploy
(deployed commit `4ade0525`). Recorded in execution order:

- **ext-intl platform requirement (the hop's defining issue).** elgg/elgg
  6.3.10 requires `ext-intl *`; the first `composer update` (38m8s wall)
  aborted in the resolution phase — "Problem 1: elgg/elgg 6.3.10 requires
  ext-intl * -> it is missing from your system" — before any lock or
  vendor write: the app image ships `intl.so` in `extension_dir` but the
  repo's overwriting `docker/app/php/extensions.ini` never loaded it (the
  same cause as pdo_mysql/gd/zip in earlier hops; the 5.1.12 tree never
  required intl, which is why the image had passed every platform check
  until this hop). Remediation (commit `41ffabc`): `extension=intl` added
  to `docker/app/php/extensions.ini`; app image rebuilt with an explicit
  `PHP_VERSION=8.2` (the S1.11 stale-env gotcha); the recreated container
  reports PHP 8.2.21 with intl loaded (`php -m`). The runtime version pin
  does not move. CI twin remediation (commit `32114a6`): the same
  requirement failed CI's `composer-install` job on the next push — that
  job's extension-prep step installed only gd on the official
  `php:8.2.21-cli` image, whose CLI runtime ships no intl; the step now
  installs `libicu-dev` through the same pinned snapshot.debian.org apt
  and compiles `gd intl` via `docker-php-ext-install`, asserting both
  extensions load; platform checks stay enforced (no
  `--ignore-platform-reqs` anywhere).
- **Local upgrade run — zero remediation.** The official routine ran in
  the browser against the verified local copy reused since S1.11
  (pre-upgrade state verified against the recorded 4 → 5 end state —
  31 tables, `elggjr_migrations` 54 — before the run; cache cleared and
  cron paused across the window, window start 2026-11-19T13:15:44Z). The
  routine completed with no fatal error and no remaining pending
  upgrades; no remediation was required. The S1.11 carry-forward
  expectations — a possible Locator-path storm re-fire for the disabled
  dropped-plugin entities, and the 4.1 commentable deprecation warnings
  (`hjwall`/`campaign`/`album`) — were not observed on this copy.
  Upgrade-window app-log capture: 0 PHP Fatal/Parse, 0 ELGG.CRITICAL,
  0 ELGG.ERROR, 0 deprecation notices.
- **Code-live-before-schema window artifact — classified, not chased.**
  96 ELGG.CRITICAL on `/search` 19:06–19:16 UTC (48 `Unknown column
  'e.deleted'` + 48 paired `ElggSite, null` cascades): the deployed
  6.3.10 code was live before `upgrade.php` ran migration
  `20230606155735` (adds `deleted`/`time_deleted`), so search queries hit
  the pre-migration schema. The window closed with the upgrade run —
  0 criticals after; search verified rendering post-upgrade.
- **Schema delta, 5 → 6 — none (recorded expectation confirmed).**
  31 → 31 tables (pre/post diff 0 lines); `elggjr_migrations` 54 → 57,
  exactly matching the 57 shipped migration files in the installed
  6.3.10 core (three applied, none skipped or failed). Entity counts:
  object 86923 → 86928 (+5, growth from the run), user 1146 / group 287 /
  site 1 unchanged (zero loss). Recorded expectation for S1.13: no schema
  delta at the 5 → 6 boundary.
- **Post-deploy verification (2026-11-19).** Admin login + dashboard
  confirmed; representative core pages (front page, Activity, Blog
  listing + post, group, profile, File, Page, discussion) rendering;
  file thumbnail + download verified; Elgg-native reset email delivered
  through the relay; 0 fatals/criticals post-window. A bot registration
  (unvalidated, ~9h old) deleted via the admin UI (user 1203 → 1202,
  objects −8). Pins unchanged: MariaDB 10.11.18 / alpine 3.23.3; PHP
  8.2.21.
- **Cron verification and the force=1 gotcha.** Cron paused across the
  upgrade window, restarted after; natural-run verification across the
  post-restart window: minute 75, fiveminute 15, fifteenmin 5, halfhour
  3, hourly 2 completions, 0 error-class lines. The four rare intervals
  (daily, weekly, monthly, yearly — midnight, Sunday midnight, the 1st,
  Jan 1) cannot elapse inside the window and were triggered manually via
  the spooled crontab's own command lines. First trigger round: every
  request arrived (HTTP 200) but the response body was empty and no
  completion lines appeared — grounded cause in the installed core:
  `Elgg\Cron::run()` gates each interval on its due time unless forced
  (`engine/classes/Elgg/Cron.php`), and the HTTP controller builds its
  response only from executed jobs — minute is always due; the rare
  intervals were not (daily had already run at midnight under 5.1.12),
  so `run()` returned no jobs and the 200 body was empty. Remediation:
  the core's own bypass, `&force=1` appended to the signed URL; all four
  intervals then completed (16:18:22–16:20:06 UTC), 0 error-class lines.
  Guard suite green against the 6.3.10 pin (138 tests, 1268 assertions),
  including `CronScheduleCoverageTest` cross-checking the committed
  crontab against the 6.3.10 core's own interval set; re-run green after
  the CI intl remediation (commit `32114a6`) touched
  `.github/workflows/ci.yml`.
- **Upstream abandonment notices (observed in the update log; no
  action).** Composer flagged five packages in the pinned core's tree as
  abandoned: `eloquent/composer-config-reader`, `eloquent/enumeration`,
  `laminas/laminas-loader`, `laminas/laminas-mail` (suggests
  symfony/mailer), `laminas/laminas-mime` (suggests symfony/mime). For
  the two laminas packages the suggested replacements are core-tree
  swaps, not app-level changes; no action taken this hop. Recorded for
  awareness at the S1.13 final hop.
- **For the next upgrade point (S1.13).** Expect the
  code-live-before-schema window at every upgrade-point deploy —
  classify by URL class + window bounds, verify the affected page class
  after the run. A manual trigger of a non-due cron interval returns an
  empty 200 by design — append `&force=1` to the signed URL (or use the
  CLI path) and verify via the scheduled-task log's completion lines,
  not the HTTP status. S1.13 owns the fresh database + dataroot restore
  from the old host (the reused copy's known orphans — old-site uploads
  after ~2026-10-21 lacking file data — are replaced by it). The five
  abandonment notices above are awareness-only; the laminas swaps land
  with the core tree at the 7.1.0 pin. The `limits.ini` 1024M headroom
  is permanent — no ini change expected unless a new migration needs
  more. Check for stale `PHP_VERSION` overrides before any rebuild —
  S1.13 moves the runtime to PHP 8.3 (per the sprint story), so a stale
  `PHP_VERSION=8.2` export would rebuild the wrong image. Pause cron
  across the upgrade window, restart after.

## Elgg major-version upgrade sequence (S1.13 record)

Story S1.13 executed the final upgrade point: the fresh production
restore replaced the reused copy with current live data — 2.3-era, so
the sequential chain re-ran in full (2.3.17 → 3.3.25 → 4.3.10 → 5.1.12
→ 6.3.10 → 7.1.4, five hops) — and the production deploy brought the
VPS to the elgg/elgg 7.1.4 / PHP 8.5.13 pin. The deploy followed Steps
1–5 above; the Run log row is added at the deploy. Recorded in
execution order:

- **Step 1 pin (commit `c202d1d01`, 2026-11-30).** elgg/elgg 7.1.4 +
  PHP 8.5.13 pinned across build and docs (per `docs/tech_stack.md`;
  the runtime is the newest exact tag the upstream base
  `coldtrick/elgg_webserver` ships, digest `sha256:81219c40…` pinned in
  the Dockerfile; app image `sfn/elgg_webserver:8.5.13-composer2`;
  first Debian 13 trixie base — the CI apt snapshot suite moves with
  it).
- **Unintended redeploy incident and branch discipline (2026-11-30,
  commit `1ccc52d0a`).** A routine push to `main` (the Step 1 pin
  commit) triggered a Coolify auto-deploy that rebuilt the app image at
  the 7.1.4/8.5.13 pin against the 6.3.10-era production database.
  Recovered per Rollback (application-only): `production` created at
  `4ade0525`, build config repointed, redeploy verified (PHP 8.2.21,
  site loads, admin login). Prevention: Coolify tracks `production`,
  advanced only via runbook-gated `git push origin main:production`;
  `main` pushes never deploy (verified 2026-11-30).
- **Step 2 fresh restore (commit `1b1379e07`, 2026-11-30).** Fresh live
  production database captured via phpMyAdmin
  (`sdb-74_hosting_stackcp_net-20261130.sql.gz`, 123M, gzip verified);
  local safety dump taken, cron stopped, database dropped and
  recreated, stripped import. Verified: 38 tables = the dump's 38
  `CREATE TABLE` statements; datalists `version=2016092300` /
  `installed=1483761119` (2.3-era fresh live copy, not the 6.3.10
  intermediate); site guid 1 SpiritualFamily.Net
  `https://spiritualfamily.net/`; entities object 87097 / user 1156 /
  group 287 / site 1 (total 88541 vs 88330 recorded 2026-11-04 — live
  growth). Cron paused across the upgrade window.
- **Hops 1–2 (commit `c863e19f9`, 2026-12-01).** Hop 1 (2.3.17 →
  3.3.25, swap pin `b84b6e1`, cached 7.4-composer2 image via
  `PHP_VERSION=7.4` — the value is the image-tag suffix; 7.4.27
  triggered a rebuild failing on the bullseye snapshot 404): the first
  `upgrade.php` run fataled at the Locator ElggUpgrade insert (subtype
  int(11), error 1366) before the schema phase; the rerun completed
  doctrine migrations 44/44 (subtype → varchar(252)); the charset async
  upgrade failed with the recorded `innodb_large_prefix` 1193 and was
  remediated with the staged `8a5e563` scratch SQL (all 16 targets
  `utf8mb4_general_ci`); pending list empty; entities 88541 → 88554
  (objects +13, zero loss), tables 38 → 32 (8 dropped = recorded
  migration list). Hop 2 (3.3.25 → 4.3.10, swap pin `1eca8db2`, no
  rebuild): `upgrade.php` completed including the subscribers backfill
  async (51016 items); 32 tables = the recorded production 4.3.10
  figure (+`elggjr_delayed_email_queue`, the 3.x upgrade_lock retired),
  migrations 52, entities 88554 → 88559 (objects +5, zero loss);
  ELGG.ERROR storm classified (S1.4-dropped/disabled plugin entities vs
  absent mod dirs), bounded, not chased.
- **Dataroot delta export and VPS staging (commits `c863e19f9`,
  `6ecc9fac6`).** `tools/dataroot_delta_export.php` ran on the old host
  (cutoff 1792368000 = 2026-10-19 UTC, 117023 entries examined): 601
  matched files in 2 batches — delta_batch_0001.zip 307 files
  126257412 bytes, delta_batch_0002.zip 294 files 23369951 bytes,
  skipped_missing 0 — downloaded to the VPS with md5sum verification
  against the manifest (both OK) and staged at `~/sfn-backups/delta`
  pending extraction at the production cutover window
  (`docs/deployment/dataroot_delta_export.md` Steps 9–10).
- **Scan-artifact cleanup and the swap-back guard incident (commit
  `58f9fb6f7`).** The 9 scan-artifact plugin entities (guids
  36274–36281+65293) were SQL-deleted children-first from the local
  4.3.10 copy (zero satellite or dependent rows). The step-boundary
  guard then reported 52917 unexpected porcelain lines: the guard regex
  itself was faulty (its vendor/mod exclusion patterns could never
  match a subpath), and the real finding underneath was that the hop-2
  swap-back to HEAD had never run (on-disk vendor matched pin
  `1eca8db2` with the index at HEAD). Remediated per the recorded swap
  traps: cron paused, container-root vendor removal, two untracked
  `src/mod` dangling symlinks (dropped diagnostics/notifications
  targets) removed link-only, HEAD pin surfaces checked out, cache
  cleared; gate verified (status_entries=0, tracked==on-disk 55060,
  CONTAINER_OK); corrected guard (subpath-aware exclusions, `-z`
  output) returned 0.
- **Hop 3 (commit `816202ec3`).** 4.3.10 → 5.1.12 (swap pin
  `87b34fe9`, rebuilt PHP 8.2.21): `upgrade.php` + all pending upgrades
  completed; windowed log 0 fatal/parse, 0 CRITICAL, 0 deprecations; 7
  ELGG.ERROR all `embed` guid 11 — the S1.11 carry-forward ghost
  re-fire, classified not chased. Schema delta matched the recorded
  4 → 5 expectation: 32 → 31 tables (`elggjr_private_settings` dropped,
  migration `20220825064811`); migrations 52 → 54 = shipped files;
  entities object 87105 → 87106 (+1 run growth), user 1156 / group 287
  / site 1 unchanged. Swap-back green.
- **Hop 4 (commit `6c4cf3b0e`).** 5.1.12 → 6.3.10 verified clean
  against the recorded 5 → 6 expectation — no schema delta (31 → 31
  tables), migrations 54 → 57 = shipped files — swap-back green; the
  hop-5 pre-state (31 tables, 57 migrations, objects 87111) confirms
  the end state.
- **Hop 5 — the ELGG_DEBUG_LEVEL blocker (commit `64681d0bc`).**
  `/upgrade.php` returned HTTP 500 boot-wide: 4x PHP Fatal
  `Elgg\Exceptions\InvalidArgumentException: Using the log level
  WARNING is not allowed` (7.1.4 `Logger::assertLevel` via the DI
  factory's `setLevel`) — the S1.8 carry-forward deprecation ("Using
  the log level WARNING has been deprecated", observed on 6.3.10)
  signaled the breakage. Source chain: local `.env`
  `ELGG_DEBUG_LEVEL=WARNING` (2.3-era uppercase) → `settings.php`
  whitelist → 7.1.4 DI `internal_services.php:92` → throw on every
  boot; the DB config table holds no debug row, so env + settings.php
  is the sole source. Fix: the `settings.php` whitelist and docblock
  moved to the PSR-3 set (debug info notice warning error critical
  alert emergency); `.env.example` default `WARNING` → `warning`;
  `LoggingEnvironmentTest`/`ComposeEnvInjectionTest` updated; local
  `.env` sed to `warning`. The core's `MigrateDebugConfig` skip was
  expected (value already PSR-3). Result: schema 31 → 31 (no 6 → 7
  delta), migrations 57 → 58 = shipped files, none pending; entities
  object 87111 → 87112, user 1156 / group 287 / site 1 unchanged (zero
  loss); post-rerun log windows 0 fatal / 0 critical / 0 error / 0
  deprecation. The sequential 2.3 → 7.1.4 path was now fully executed
  locally.
- **Step 4 post-upgrade verification (commit `d8cc9e0af`,
  2026-12-01).** Admin sign-in + Administration dashboard reachable;
  core pages (front, Activity, Blog listing + post, group, profile,
  File, Pages item, discussion) all render; runtime probe PHP 8.5.13
  (cli); browsing-window log capture 0 fatal/parse/CRITICAL/ERROR/
  deprecation matches. Cron stayed stopped pending Step 5.
- **Step 5 scheduled maintenance (commit `5e849246f`).** Cron
  restarted; natural-run completions: minute 2935, fiveminute 585,
  fifteenmin 192, halfhour 98, hourly 50; the four rare intervals
  triggered via the spooled crontab command lines with `force=1` (the
  S1.12 gotcha) — 1 completion each; 0 error-class lines in the cron
  container log and app-cron.log; rotation intact (active app-cron.log
  9.0M + .gz artifacts). Guard suite on the 7.1.4 pin: OK (149 tests,
  1348 assertions).
- **Step 6 pre-upgrade production backup (commit `3bb9f63d6`,
  2026-12-01).** VPS dbm container: `mariadb-dump --single-transaction`
  piped to gzip → `sfn-elgg-20261201T194819.sql.gz` 96M (DUMP_OK real
  14.886s), gzip verified; restorability into scratch `backup_verify`
  (IMPORT_OK real 6m48.712s): 31 = 31 tables (dump `CREATE TABLE` count
  = restored count); scratch dropped. Artifact in `~/sfn-backups/`
  outside the repository — the Step 7 deploy gate passed.
- **Step 7 production deploy and email verification (commits
  `dbd17e88c`/`6fc5c9ea5`, redeploy `a06cac259`, record `fe06e6fe1`,
  2026-12-02).** Two email fixes landed before the deploy: the Symfony
  mailer routed through the msmtp wrapper (`dbd17e88c`) and the elgg
  7.1.4 settings template re-adopted with the env wirings
  (`6fc5c9ea5`). `production` fast-forwarded `3bb9f63d6..a06cac259` via
  the gated `git push origin main:production`; Coolify rebuild at the
  7.1.4/8.5.13 pin. Post-rebuild probes: 0 already-loaded startup
  warnings (ini dedup), the msmtp override baked (1 match in the
  container's `settings.php`), 0 `extension=` lines in the overwriting
  conf.d ini, pdo_mysql/gd/zip/intl all loaded via the base image's
  docker-php-ext loaders. Lost-password email delivered end-to-end
  (user-confirmed) — Symfony sendmail transport →
  `/usr/local/bin/msmtp-sendmail -t` → stackmail relay, envelope from
  `noreply@spiritualfamily.online`.
- **Sequential upgrade path complete (REQ-FR-PU-5).** The five-hop
  chain 2.3.17 → 3.3.25 → 4.3.10 → 5.1.12 → 6.3.10 → 7.1.4 is executed
  locally and in production on PHP 8.5.13; the S1.9–S1.13 records above
  are the reusable template for future major-version moves.
- **Carry-forward work.** The delta batches staged at VPS
  `~/sfn-backups/delta` await the cutover window (extraction per
  `docs/deployment/dataroot_delta_export.md` Steps 9–10; the cutover
  re-applies the site URL `spiritualfamily.online` and the site email
  `noreply@spiritualfamily.online` after the restore). Follow-ups
  carried in the `dbd17e88c` body: APP_CRON tokens in Coolify, durable
  `logs/` provisioning, `coolify.md` mail-path drift.

## Run log

One row per production deploy:

| Date | Commit | Backup file | Restorability check | Notes |
| :--- | :--- | :--- | :--- | :--- |
| 2026-10-20 | initial S1.6 deployment (Steps 1–5) | n/a — pre-runbook | n/a | baseline deployed; production email verified |
| 2026-10-21 | n/a — data migration only (runbook Steps 1–2, 4; no code deploy) | `sfn-elgg-20261020T191947.sql.gz` (pre-migration, empty DB) + `spirihf6_elgg114.sql.gz` (source dump) | 0-table empty-dump check; gate = S1.3 restore check | Step 7: production dump restored into dbm; baseline-sync exact match |
| 2026-10-22 | `8593c88` | `sfn-elgg-20261022T175255.sql.gz` | passed — 36 tables | clean re-deploy (S1.6 Step 8); premature deploy recovered via volume re-attach; domain → `spiritualfamily.online` |
| 2026-11-05 | `b84b6e1` | `sdb-74_hosting_stackcp_net.sql.gz` (Step 7 pre-upgrade, restorability verified 2026-11-04) + `sfn-elgg-20261104T162613.sql.gz` (fresh pre-restore) + `sfn-elgg-broken-20261105T230009.sql.gz` (intermediate-state forensic) | passed — 38 tables | S1.9 Step 8: production upgraded Elgg 2.3.17 → 3.3.25. Converged over four commits: `09ed6dec` (image baked without vendor/ — untracked since the S1.9 composer-install pivot the Dockerfile never implemented), `afe8b45d` (vendor re-tracked), `1cf33e85` (`!src/vendor/**` — the `**/cache/` pattern stripped the psr/cache package, fataling every full boot), `b84b6e1` (`ELGG_WWWROOT` pin — the request sniff yields http:// behind the TLS proxy, failing the upgrade path's RewriteTest self-check). The first upgrade pass completed all migrations but died at the psr fatal before the completion phase; recovered via clean Step 7-dump restore + full re-run. Charset async upgrade remediated with the recorded manual SQL (16 tables → utf8mb4_general_ci); pending list empty; post-upgrade bot registration deleted |
| 2026-11-16 | `d2feb7a5` | `sfn-elgg-20261116T100100.sql.gz` (pre-deploy, 3.3.25 state) + `sdb-74_hosting_stackcp_net-20261114.sql.gz` (S1.10 Step 8 authoritative-data backup, retained) | passed — 31 tables (31 = 31 `CREATE TABLE`) | S1.10 Step 9: production upgraded Elgg 3.3.25 → 4.3.10 in place (data = 2026-11-04 old-live snapshot; fresh live-site sync deferred to S1.13). Pin commit `1eca8db2` (2026-11-14). Blocker remediated pre-upgrade: two 2.3-era bundled plugins dropped from the Elgg 4 bundle (`diagnostics` guid 9, `notifications` guid 25) with entities still enabled → `Cannot include elgg-plugin.php` ELGG.ERROR on every boot (2436× each in 3h); both entities disabled + cache cleared, verified 0 errors in a 5m browsing-only window — the storm re-fired via the upgrade run's Locator path (deploy-day capture: 2490 + 2491 lines, bounded 12:36:07–13:26:57, none after; see the S1.10 record); both entities subsequently auto-removed by the upgrade run (admin notification; not manual), end state verified absent. Schema delta: +`elggjr_delayed_email_queue` (migration `20210412110921`); `elggjr_migrations` 44 → 52 (= shipped migration files). Cron paused across the upgrade window, restarted after. 4.1 commentable deprecation warnings (`hjwall`/`campaign`/`album`) noted for S1.11 |
| 2026-11-18 | `87b34fe9` | `sfn-elgg-20261117T194304.sql.gz` (pre-deploy, 4.3.10 state, restorability verified 2026-11-17: 32 = 32 tables) + `sfn-elgg-20261117T183058.sql.gz` (S1.11 Step 8 pre-upgrade backup, retained) | passed — 32 tables (32 = 32 `CREATE TABLE`) | S1.11 Step 9: production upgraded Elgg 4.3.10 → 5.1.12 on PHP 8.2.21 (Coolify `PHP_VERSION` 7.4 → 8.2 before deploy). Deployed in three stages: `0e068977` (upgrade + first Move Files run), `ddcd7bbe` (limits.ini 512M + composer CLI exemption), `87b34fe9` (memory_limit 1024M) — the Move Files async upgrade (3403 items) was blocked by GD memory fatals until 1024M. Embed ghost-plugin storm classified (696 ELGG.ERROR lines, all `embed` guid 11, boot + Locator paths 20:09–20:17 UTC 2026-11-17, end state verified absent on the redeploy boot). Schema delta: `elggjr_private_settings` dropped (migration `20220825064811`), 32 → 31 tables; `elggjr_migrations` 52 → 54 (= shipped files). Icon remediation: 10 zero-byte masters (interrupted icon generation; the re-run marked entities migrated without regenerating) deleted and regenerated via a scratch script with ignore access. Site email stale (`site@spiritualfamily.net` → `noreply@spiritualfamily.online`, elggjr_metadata guid 1) — relay 550 rejections fixed, Elgg-native reset email verified. Cron paused across the upgrade window, restarted after. Post-upgrade: core pages render, 0 fatals/criticals, file thumbnails + download button verified. Mailbox password rotation pending (debug trace exposed it) |
| 2026-11-19 | `4ade0525` | `sfn-elgg-20261119T172204.sql.gz` (S1.12 Step 7 pre-upgrade backup, restorability verified 2026-11-19: 31 = 31 tables) | passed — 31 tables (31 = 31 `CREATE TABLE`) | S1.12 Step 8: production upgraded Elgg 5.1.12 → 6.3.10 in place on PHP 8.2.21 (runtime pin unchanged; `PHP_VERSION=8.2` confirmed in Coolify settings pre-deploy; intl loaded in the deployed container). Schema delta: none (31 → 31, per the recorded 5 → 6 expectation); `elggjr_migrations` 54 → 57 (= shipped files). Code-live-before-schema window artifact: 96 ELGG.CRITICAL (48 `Unknown column 'e.deleted'` + 48 paired `ElggSite, null` cascades) on `/search` 19:06–19:16 UTC — 6.3.10 code live before `upgrade.php` ran migration `20230606155735` (adds `deleted`/`time_deleted`); window closed by the upgrade run, 0 criticals after; search verified rendering post-upgrade. Bot registration (unvalidated, ~9h old) deleted via admin UI (user 1203 → 1202, objects −8). Cron paused across the upgrade window, restarted after; minute interval resumed, 0 error-class lines. Post-upgrade: core pages render, file thumbnail + download verified, Elgg-native reset email through the relay, 0 fatals/criticals post-window. Gotcha for S1.13: expect the code-live-before-schema window at every upgrade-point deploy — classify by URL class + window bounds, verify the affected page class after the run |
| 2026-11-30 | broken build from `c202d1d01` (unintended redeploy); recovered at `production` = `4ade0525` | n/a — application-only incident, no data operation | n/a | Unintended redeploy: a routine push to `main` (S1.13 Step 1 pin commit, elgg/elgg 7.1.4 + PHP 8.5.13) triggered a Coolify auto-deploy that rebuilt the app image at the 7.1.4/8.5.13 pin against the 6.3.10-era production database. Recovery per Rollback (application-only problem): `production` branch created at `4ade0525` (the 2026-11-19 S1.12 deploy commit), the Coolify build config repointed to it, redeploy — verified PHP 8.2.21 in the app container, site loads, admin login works. Prevention (Branch discipline, `docs/deployment/coolify.md`): Coolify tracks `production`, advanced only via runbook-gated `git push origin main:production`; `main` pushes never deploy (verified 2026-11-30 — the Step 2 state push to `main` produced no new deployment) |
| 2026-12-02 | `a06cac259` | n/a — application-only redeploy (email fixes), no data operation | n/a | S1.13 Step 7 redeploy of the SMTP-direct email fixes (`dbd17e88c` + `6fc5c9ea5`): `production` fast-forwarded `3bb9f63d6..a06cac259`, Coolify rebuild at the Elgg 7.1.4 / PHP 8.5.13 pin. Post-rebuild probes green: 0 already-loaded startup warnings (ini dedup verified), emailer override baked (1 `msmtp-sendmail` match in the container's `settings.php`), 0 `extension=` lines in the overwriting conf.d ini, pdo_mysql/gd/zip/intl all loaded via the base image's docker-php-ext-*.ini loaders. Step 13 re-verify Y: lost-password email delivered end-to-end — Symfony sendmail transport → msmtp wrapper → stackmail relay, from `noreply@spiritualfamily.online`. Follow-ups carried in the `dbd17e88c` body: APP_CRON tokens in Coolify, durable `logs/` provisioning, `coolify.md` mail-path drift |
