# Repository Agent Notes

Operational conventions for Orcha (Orchestration Agent) working in this repository.

## Repository Layout (First Two Levels)

```text
.
├── .github/workflows/   CI pipeline (composer validate, lock install, PHP lint, image build)
├── docker/
│   ├── app/             App webserver image (PHP + Composer 2; php/ ini overrides)
│   └── cron/            Cron image (BusyBox crond; bakes committed crontab)
├── docs/
│   ├── analysis/        Story steps reports (S<X.Y>-story-steps.md)
│   ├── architecture/    Architecture and frontend design artifacts
│   ├── baseline/        Pinned baseline versions
│   ├── dependencies/    Dependency-management reports (S<X.Y>-dependencies.md)
│   ├── deployment/      Deploy runbook and Coolify setup
│   ├── pkgs/            Per-plugin package-lookup snapshots (JSON)
│   ├── requirements/    Core requirements
│   ├── sprints/         Sprint story files (sprint_<n>_stories.md)
│   ├── tmp/             Temporary task workspace (editable fork clones in docs/tmp/<plugin>-fork/)
│   ├── verification/    Verification records (e.g., S1.7 cron cleanup run)
│   └── vision/          Project vision
├── src/
│   ├── bin/             Operational shell scripts (e.g., install_preflight.sh)
│   ├── elgg-config/     Elgg configuration (settings.php)
│   ├── mod/             Elgg plugin directory
│   ├── tests/           Guard test suite (PHPUnit)
│   └── vendor/          Composer dependencies, including vendored Elgg core
└── tmp/                 Gitignored scratch space (upstream source, read-only material)
```

## Development Stack & Test Suite

Plain `docker compose ...` runs the production-shaped stack (bakes `src/` only, no repo bind mounts, tests fail). **Every local `docker compose` command must pass both `compose.yml` and `compose.dev.yml`** (the dev overlay mounts the repo at `/var/www`): never run `docker compose` with only `compose.yml`, and do not rely on `compose.override.yml` (this project does not use one). Either repeat `-f compose.yml -f compose.dev.yml` on every command, or export `COMPOSE_FILE=compose.yml:compose.dev.yml` in the shell:

1. **Start/build dev stack:**

   ```bash
   docker compose -f compose.yml -f compose.dev.yml up -d --build
   ```

   Mounts are fixed at container creation: a container started without the dev overlay (or before the overlay existed) has no repo bind mounts and serves only the baked `src/`. Recreate it with both files to restore live mounts:

   ```bash
   docker compose -f compose.yml -f compose.dev.yml up -d --force-recreate --no-deps app
   ```

2. **Run guard test suite** (AFM bounded, log-forwarded form; every element is mandatory):

   ```bash
   mkdir -p .log && bash -o pipefail -c "docker compose -f compose.yml -f compose.dev.yml exec -T app composer test -- --stop-on-failure 2>&1 | tail -n 50" > .log/composer-test.log 2>&1 && { echo OK; tail -n 1 .log/composer-test.log; } || { echo FAILED; tail -n 20 .log/composer-test.log; }
   ```

   Element reasons: `mkdir -p .log &&` creates the gitignored log directory first so the redirect cannot fail; `bash -o pipefail -c` guarantees bash (the runner may be dash) and preserves the suite's exit code through the pipe; `--stop-on-failure` halts at the first failing test instead of dumping every failure of a large suite; `2>&1` merges Composer's stderr noise into the same stream; `| tail -n 50` bounds what the log holds while always retaining the tail, where the result block prints; `> .log/composer-test.log 2>&1` keeps the chat channel to the status lines; `&& { echo OK; tail -n 1 .log/composer-test.log; }` prints OK plus the runner's summary only when every test passed; `|| { echo FAILED; tail -n 20 .log/composer-test.log; }` prints FAILED plus the failure block tail on any failure.

## Container Logs & Dataroot Permissions

- **Log reading:** Never read `/dev/stdout` or `/dev/stderr` symlinks (e.g., `/var/log/apache2/error.log`) via `docker compose exec`—those pipes never close and hang indefinitely. Use `docker compose logs <service>` for stdout/stderr, and `exec` only for regular files on disk.
- **Dataroot writes:** `docker compose exec` defaults to `root`, whereas the app writes the dataroot as `www-data` (`33:33`). Always run commands that create or write active app files (such as `ELGG_LOG_FILE`) as `www-data:www-data` (root-owned cron gzip rotations are expected). The named form resolves inside the container to `33:33`; the numeric form is equivalent and remains valid if the name is ever absent:

  ```bash
  docker compose -f compose.yml -f compose.dev.yml exec -T --user www-data:www-data app php -r 'error_log("exec-session probe", 3, getenv("ELGG_LOG_FILE"));'
  ```

- **Repair root-owned active logs:**

  ```bash
  docker compose -f compose.yml -f compose.dev.yml exec -T app sh -c 'chown www-data:www-data "$ELGG_LOG_FILE"'
  ```

## Duration Capture for Long-Running Commands

Embed timing in the same run for DB dumps/imports, image builds, and long test runs (never estimate afterwards), using `bash -o pipefail -c` (dash runner rules: `.agent/AGENTS.md`):

- Redirected to `.log/`: `bash -o pipefail -c '{ time <long-running command>; } > .log/<name>.log 2>&1'`
- Unredirected stdout pipes (DB imports): `bash -o pipefail -c 'time <pipeline>'` (worked instance: `docs/deployment/deploy_runbook.md`, Step 2 import).

## Empty Bind Mounts Recovery (Docker Desktop / WSL)

If tests fail with `Command "test" is not defined.` or `/var/www/html` is empty inside `app` (this also empties `/tmp/app-cron` in `cron`, so scheduled jobs silently no-op until container recreation):

1. **Verify host-daemon visibility:**

   ```bash
   docker run --rm -v "$PWD/src:/probe:ro" alpine:3.23.3 ls /probe
   ```

2. **Recreate affected containers** (leave `dbm` running):

   ```bash
   docker compose -f compose.yml -f compose.dev.yml up -d --force-recreate --no-deps app cron
   ```

3. Re-run the guard test suite to confirm green.

## Working-Tree Version Swaps (Upgrade Hops)

To temporarily check out an older core pin (`src/composer.json`, `src/composer.lock`, `src/vendor/`, `src/mod/`) for `upgrade.php` and swap back to `HEAD`:

1. **Find a commit with a tracked `vendor/` tree:** Run `git --no-pager log --oneline -- src/composer.json` and verify `git --no-pager ls-tree <commit> src/vendor | head -n 3` is non-empty.
2. **Remove root-owned `vendor/` inside the container before host checkout** (otherwise host `rm -rf` aborts on permissions):

   ```bash
   docker compose -f compose.yml -f compose.dev.yml exec -T app sh -c 'rm -rf /var/www/html/vendor && echo REMOVED'
   git --no-pager checkout <commit> -- src/vendor
   ```

3. **Clear staged `AD` index entries after swapping back to `HEAD`:**

   ```bash
   git --no-pager reset HEAD -- src/vendor src/mod
   ```

4. **Clear app cache** (never touch dataroot/filestore):

   ```bash
   docker compose -f compose.yml -f compose.dev.yml exec -T app sh -c 'rm -rf "$WWW_CACHE"/*'
   ```

5. **Verify before running:** Confirm `git --no-pager status --porcelain -- src/composer.json src/composer.lock src/vendor src/mod` is empty, `git --no-pager ls-tree -r HEAD src/vendor | wc -l` matches `find src/vendor -type f | wc -l`, and autoloader exists:

   ```bash
   docker compose -f compose.yml -f compose.dev.yml exec -T app sh -c 'test -f /var/www/html/vendor/autoload.php && echo CONTAINER_OK || echo CONTAINER_MISSING'
   ```

## Third-Party Plugin Fixes

General fork rules (default branch only, no in-place edits/patch series/gitlinks, SSH-only auth, `docs/tmp/` scratch rules, and aider `/add` workarounds) live in `.agent/AGENTS.md` (`## Forked Third-Party Code`, `## Command Suggestions`, `## Context Window Management` item 14). Project-specific mappings and commands:

- **Tracked mirror:** `src/mod/<plugin>` (edit via aider in the fork first; move any uncommitted mirror edits into the fork before continuing).
- **Editable fork clone:** `docs/tmp/<plugin>-fork`.
- **Registry:** `docs/manual_plugins.md` (record fork URL, default branch, and full commit hash).
- **Upstream check first:** For Composer plugins, check Packagist `elgg/elgg` require/conflict constraints; for manual plugins, check upstream releases. Record the checked version and constraint in the step's commit body. Prefer a compatible upstream release over a fork.
- **Ignore files:** `.gitignore` and `.agent/.aiderignore` both use `tmp/` followed by `!docs/tmp/`.
- **Detect default branch:** `git --no-pager -C docs/tmp/<plugin>-fork symbolic-ref refs/remotes/origin/HEAD --short`
- **Fast-forward port branch (when default is its ancestor):** `git --no-pager -C docs/tmp/<plugin>-fork checkout <default-branch> && git --no-pager -C docs/tmp/<plugin>-fork merge --ff-only <port-branch> && git --no-pager -C docs/tmp/<plugin>-fork push origin <default-branch>`
- **Sync pushed default branch into mirror:** `git --no-pager -C docs/tmp/<plugin>-fork fetch origin --prune && git --no-pager -C docs/tmp/<plugin>-fork checkout <default-branch> && git --no-pager -C docs/tmp/<plugin>-fork pull --ff-only origin <default-branch> && rsync -a --delete --exclude=.git docs/tmp/<plugin>-fork/ src/mod/<plugin>/`
- **Fallback without rsync:** `rm -rf src/mod/<plugin> && mkdir -p src/mod/<plugin> && git --no-pager -C docs/tmp/<plugin>-fork archive origin/<default-branch> | tar -x -C src/mod/<plugin>/`
- **Verify sync (must print nothing):** `diff -rq --exclude=.git docs/tmp/<plugin>-fork src/mod/<plugin>`

## Legacy Plugin Ports

When porting a legacy plugin to a newer Elgg major version, carry every functionality registered by the legacy bootstrap (`start.php`, `manifest.xml`) into the new manifest or an equivalent registration. Never rename, drop, or abandon legacy functionality instead of upgrading it. If an item cannot be ported yet, record it in `docs/manual_plugins.md` with the reason and keep it tracked until ported.

When an API call is removed in the target version, search the installed core source and the upgrade notes for its replacement before deleting the call. If no direct replacement exists, determine what the call did and search for a replacement for that behavior. Only remove the call when neither exists, and record the search and the reason in the step's commit body.

## End-to-End Plugin Verification Probe

To verify a plugin works end to end, save a real entity as a logged-in user, check it appears in the listing, the widget, and the river, then delete it and confirm the database is clean. Example for `videos` (user guid 36):

```bash
docker compose -f compose.yml -f compose.dev.yml exec -T --user www-data:www-data app sh -c 'php -r '\''require "/var/www/html/vendor/autoload.php"; $app = Elgg\Application::getInstance(); $app->start(); _elgg_services()->session_manager->setLoggedInUser(get_entity(36)); $v = new ElggVideos(); $v->owner_guid = 36; $v->container_guid = 36; $v->access_id = 2; $v->title = "Verification probe video"; $v->description = "probe"; $v->video_url = "https://www.youtube.com/watch?v=nomxXk6Q1rk"; $v->variant = "embed"; echo "SAVED=" . ($v->save() ? "yes" : "no") . " GUID=" . ($guid = $v->guid) . "\n"; $river = elgg_create_river_item(["view" => "river/object/videos/create", "action_type" => "create", "subject_guid" => 36, "object_guid" => $guid]); echo "IN_LISTING=" . (strpos(elgg_list_entities(["type" => "object", "subtype" => "videos", "container_guid" => 36, "limit" => 20, "pagination" => false]), "Verification probe video") !== false ? "yes" : "no") . "\n"; elgg_set_page_owner_guid(36); $w = new ElggWidget(); $w->owner_guid = 36; echo "IN_WIDGET=" . (strpos(elgg_view("widgets/videos/content", ["entity" => $w]), "Verification probe video") !== false ? "yes" : "no") . "\n"; echo "IN_RIVER=" . (strpos(elgg_view("river/object/videos/create", ["item" => $river]), "embedvideo") !== false ? "yes" : "no") . "\n"; echo "DELETE=" . ($v->delete() ? "yes" : "no") . "\n"; elgg_delete_river(["object_guid" => $guid]); echo "CLEANED\n";'\'' 2>&1
```

Confirm the entity and river row are gone (substitute the printed GUID), and check the log for new entries:

```bash
docker compose -f compose.yml -f compose.dev.yml exec -T dbm sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" -N -e "SELECT COUNT(*) FROM mysqldb.elggjr_entities WHERE guid IN (<guid1>, <guid2>); SELECT COUNT(*) FROM mysqldb.elggjr_river WHERE object_guid IN (<guid1>, <guid2>);"' 2>&1 | grep -v Warning
```

Expected: `SAVED=yes`, `IN_LISTING=yes`, `IN_WIDGET=yes`, `IN_RIVER=yes`, `DELETE=yes`, `CLEANED`, both counts `0`, and no new log lines.

- Always boot with `Elgg\Application::getInstance()` then `$app->start()`; `require vendor/autoload.php` alone has no core lib functions, and `Elgg\Application::loadCore()` leaves `_elgg_services()` null.
- Log in with `_elgg_services()->session_manager->setLoggedInUser(get_entity(<guid>))` (property `session_manager`, not `sessionManager`); without a logged-in user `$entity->save()` throws `InvalidArgumentException: User 0 tried to create ... wasn't permitted to write to the owner's container`.
- `elgg_create_river_item()` returns an `ElggRiverItem` object, not an integer id.
- `Elgg\Database::deleteData()` and `getDataRow()` require a `QueryBuilder`, not a SQL string; use `elgg_delete_river(['object_guid' => $guid])` and `$entity->delete()`, and read the table prefix from `_elgg_services()->config->dbprefix`.
- HTTP page checks must send `-H "Host: <ELGG_WWWROOT host:port>"` (e.g. `v2.sfnapp.local:3010`), otherwise Elgg returns `400`.
- For other plugins, replace the entity class, the listing options, and the widget/river view names with the plugin's own (for example `SBW\Campaigns\Campaign` in `sbw_campaigns`).

## Commit Guard for Tracked Trees

`src/vendor/` and `src/mod/` are tracked. When a step regenerates them (for example `composer update`), include both in the expected file set for the commit guard. Verify the full status with `git --no-pager status --porcelain | wc -l` and compare against the expected count, not a truncated tail.

## Production Deployment

Follow `docs/deployment/deploy_runbook.md` (mandatory pre-deploy database backup). Platform configuration: `docs/deployment/coolify.md`.
