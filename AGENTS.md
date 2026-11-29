# Repository Agent Notes

Operational conventions for AI assistants working in this repository.

## Repository layout (first two directory levels)

```text
.
├── .github/
│   └── workflows/       CI pipeline (composer validate, lock install, PHP lint, image build)
├── docker/
│   ├── app/             App webserver image (PHP runtime + Composer 2; bakes the src/ tree and php/ ini overrides)
│   └── cron/            Cron image (BusyBox crond; bakes the committed crontab)
├── docs/
│   ├── analysis/        Story steps reports (S<X.Y>-story-steps.md)
│   ├── architecture/    Architecture and frontend design artifacts
│   ├── baseline/        Pinned baseline versions
│   ├── dependencies/    Dependency-management reports (S<X.Y>-dependencies.md)
│   ├── deployment/      Deploy runbook and Coolify setup
│   ├── pkgs/            Per-plugin package-lookup snapshots (JSON) backing the Composer-vs-manual install split
│   ├── requirements/    Core requirements
│   ├── sprints/         Sprint story files (sprint_<n>_stories.md)
│   ├── verification/    Verification records (e.g., the S1.7 cron cleanup run)
│   └── vision/          Project vision
└── src/
    ├── bin/             Operational shell scripts (install_preflight.sh: pre-install checks for the Elgg web installer)
    ├── elgg-config/     Elgg configuration (settings.php)
    ├── mod/             Elgg plugin directory
    ├── tests/           Guard test suite (PHPUnit; run via composer test)
    └── vendor/          Composer dependencies, including the vendored Elgg core
```

## Development stack and test suite (required command form)

The development stack is the **merged** Compose definition. Plain
`docker compose ...` (compose.yml only) runs the production-shaped stack:
its app container bakes only the `src/` tree and carries no repo bind
mounts, so the guard test suite (`src/tests/`) cannot run there — it
reports "No tests executed!" or fails on missing repo files.

Always pass both files for development and testing:

1. Start/build the dev stack:

```bash
docker compose -f compose.yml -f compose.dev.yml up -d --build
```

2. Run the guard test suite:

```bash
bash -o pipefail -c "docker compose -f compose.yml -f compose.dev.yml exec -T app composer test -- --stop-on-failure 2>&1 | tail -n 50"
```

The dev bind mounts (`compose.dev.yml`) map the repo into the container;
the tests resolve the repo root at `/var/www`.

Command form rationale: the `bash -o pipefail -c` wrapper guarantees bash
(the command runner may be dash, as in the duration-capture form below)
and `pipefail` preserves the suite's exit code through the pipe;
`--stop-on-failure` halts at the first failing test instead of dumping
the whole failure list across the suite; `2>&1 | tail -n 50` merges
Composer's stderr noise into one bounded stream that still ends with the
result block (`OK (N tests, M assertions)` or the failure summary). The
duration-capture form below shares the wrapper and
`--stop-on-failure` — it keeps the full-output `.log/` redirect instead
of a displayed `tail`: the log itself is the bounded record.

## Container log reading (required command form)

Never read `/dev/stdout` or `/dev/stderr` through `docker compose exec`
(e.g. `grep ... /var/log/apache2/error.log`): inside an `exec` session
those device symlinks are the session's own pipes, which never close, so
the command hangs until interrupted. `docker compose logs <service>` is
the correct reader for stdout/stderr sinks; only regular files on disk
may be read through `exec`.

## Dataroot writes from exec sessions (required command form)

`docker compose exec` runs as root by default, while the app writes the
dataroot as www-data (uid 33). A file or directory created by a root exec
session under the dataroot (e.g. a log probe creating the `ELGG_LOG_FILE`
file) is root-owned, and the app's writes to it then fail silently. Run
one-off commands that create or write dataroot files as www-data:

```bash
docker compose -f compose.yml -f compose.dev.yml exec -T --user 33:33 app php -r 'error_log("exec-session probe", 3, getenv("ELGG_LOG_FILE"));'
```

If a root-owned file was already created, repair its ownership before
re-testing (the path comes from the container's own `ELGG_LOG_FILE`):

```bash
docker compose -f compose.yml -f compose.dev.yml exec -T app sh -c 'chown www-data:www-data "$ELGG_LOG_FILE"'
```

Root-owned gzip archives written by the cron rotation scripts are
expected — only files the app itself writes (the active `ELGG_LOG_FILE`
log) must stay www-data-owned.

## Duration capture for long-running commands (required command form)

Any command whose duration is part of the verification record (database
dumps and imports, image builds, long test runs) embeds a duration counter
in the same run — never estimated or reconstructed afterwards. Prefix the
command with `time` (bash builtin; prints `real`/`user`/`sys` to stderr):

```bash
time gunzip -c tmp/sfn-backups/sdb-74_hosting_stackcp_net-20261114.sql.gz | docker compose -f compose.yml -f compose.dev.yml exec -T dbm sh -c 'mariadb -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"'
```

`time` writes to stderr, so a stdout-only redirect keeps it visible; when
the whole command is redirected with `2>&1` into a `.log/` file, wrap it in
braces so the timing lands in the log beside the output:

```bash
{ time docker compose -f compose.yml -f compose.dev.yml exec -T app composer test -- --stop-on-failure; } > .log/guard-suite.log 2>&1
```

The command runner here is dash (`/bin/sh`), where the bash builtin `time`
does not exist: a bare `time …` or brace group submitted to the runner
fails with `/bin/sh: 1: time: not found` and the pipeline never executes —
observed on the S1.10 charset conversion, where an `OK` echo covered an
empty log while the database was left untouched. When a command goes
through the runner rather than an interactive bash shell, wrap the whole
thing in the same `bash -o pipefail -c` wrapper the test-suite section
requires, so the builtin resolves:

```bash
bash -o pipefail -c '{ time docker compose -f compose.yml -f compose.dev.yml exec -T app composer test -- --stop-on-failure; } > .log/guard-suite.log 2>&1'
```

## Empty bind mounts recovery (Docker Desktop/WSL)

If the guard suite fails with `Command "test" is not defined.`, or
`ls -a /var/www/html` inside the app container shows an empty directory while
the host checkout has files, the container's repo bind mounts resolved empty
at creation time (Docker Desktop/WSL file-sharing failure: the daemon saw an
empty tree when the containers were created). The cron container is affected
too — an empty `/tmp/app-cron` bind seeds an empty spool crontab, so scheduled
jobs silently no-op until it is recreated.

1. Confirm the daemon sees the repo now (throwaway probe; a real file listing
   means only the containers need recreating):

```bash
docker run --rm -v "$PWD/src:/probe:ro" alpine:3.23.3 ls /probe
```

2. Recreate the affected containers so their mounts re-resolve (`dbm` has no
   repo binds — leave it running):

```bash
docker compose -f compose.yml -f compose.dev.yml up -d --force-recreate --no-deps app cron
```

3. Re-run the guard suite (command in "Development stack and test suite") and
   confirm green.

## Working-tree version swaps (upgrade hops)

Upgrade steps that must run an intermediate core version against the local
database copy swap the pin surfaces — `src/composer.json`,
`src/composer.lock`, `src/vendor/`, `src/mod/` — to the previous pin's
commit, run `upgrade.php`, then swap back to HEAD. Locate the source commit
with `git --no-pager log --oneline -- src/composer.json` and pick the one
holding both the composer pin and a complete tracked vendor tree (vendor
was untracked during early composer work; verify with
`git --no-pager ls-tree <commit> src/vendor | head -n 3` — a tree line, not
empty). Three traps make the naive swap fail silently:

1. **Root-owned vendor files abort the host-side removal.** Past
   in-container composer runs leave root:root files under `src/vendor/`; a
   host `rm -rf src/vendor && git checkout <commit> -- src/vendor` chain
   aborts on the first undeletable file and the `&&` skips the checkout,
   leaving a mangled partial tree (missing `autoload.php`, a file count
   matching neither pin). Remove the tree as container root first, then
   checkout as the host user:

```bash
docker compose -f compose.yml -f compose.dev.yml exec -T app sh -c 'rm -rf /var/www/html/vendor && echo REMOVED'
git checkout <commit> -- src/vendor
```

2. **`git checkout <commit> -- <path>` never removes index entries the
   commit lacks.** Swapping back to HEAD leaves the previous pin's
   deleted-package entries staged (`status --porcelain` shows `AD` rows for
   every file only the old pin tracked) even though the worktree is already
   correct. Reset the index to the commit — it drops absent entries and
   touches nothing on disk:

```bash
git reset HEAD -- src/vendor src/mod
```

3. **Verify before running anything.** The swap is complete only when all
   three hold: `git --no-pager status --porcelain -- src/composer.json src/composer.lock src/vendor src/mod` prints nothing; the tracked and
   on-disk vendor file counts match (`git --no-pager ls-tree -r HEAD src/vendor | wc -l` vs `find src/vendor -type f | wc -l`); and the
   container sees the tree:

```bash
docker compose -f compose.yml -f compose.dev.yml exec -T app sh -c 'test -f /var/www/html/vendor/autoload.php && echo CONTAINER_OK || echo CONTAINER_MISSING'
```

Clear the cache volume after every swap (`rm -rf "$WWW_CACHE"/*` inside the
app container) so no previous core version's caches leak into the run;
never touch the dataroot — the filestore lives there.

## Production deployment

Production deploys follow `docs/deployment/deploy_runbook.md` (mandatory
pre-deploy database backup). Platform setup: `docs/deployment/coolify.md`.
