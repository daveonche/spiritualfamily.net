# Dataroot Delta Export from the Old Shared Host

Operational walkthrough for transferring the old live site's dataroot
delta — the files added or modified since the VPS dataroot snapshot — to
the VPS, using `tools/dataroot_delta_export.php`. The old host
(`spiritualfamily.net`, shared StackCP hosting) has no SSH access and
its full dataroot is ~48 GB, so a full transfer is impractical; the
delta since the recorded ~2026-10-21 VPS transfer is a small fraction
of that.

This procedure is the dataroot half of the Story S1.13 fresh restore
(the database half is the dump restore recorded in the deploy runbook)
and of the revised production cutover, which restores the
locally-upgraded database and the delta dataroot together.

## How the tool works

`tools/dataroot_delta_export.php` is a single-file PHP script uploaded
into the old site's web root. It never modifies the dataroot — it only
reads it, so the live site keeps serving users while it runs. It is
driven entirely through browser URLs and:

1. **Scans** the dataroot for files whose modification time is newer
   than a cutoff epoch, in short resumable requests (shared hosting
   kills long-running PHP requests, so the walk is split across
   reloads).
2. **Packs** the matching files into batches of at most ~128 MB
   (uncompressed) / 1000 files, as `.zip` — or `.tar` when the host
   lacks ZipArchive.
3. **Lists** a JSON manifest of the batches with sizes and md5
   checksums.
4. **Downloads** each batch as a normal file download; an interrupted
   download resumes via HTTP Range instead of restarting.

State (the match list, the batches, the manifest) lives in a
`.delta_export_state/` directory next to the script, denied to the web
by a generated `.htaccess`. Delete the script and that directory once
the transfer is verified.

## Step 1 — Generate the access key

The script sits on a public website, so every request must present a
secret key. Generate one on any machine:

```bash
openssl rand -hex 16
```

This prints a random string such as
`9f2ac31b8e7d4a5c6b0f1e2d3a4b5c6d` — that string is the access key.
Treat it like a password: never paste it into chat logs, tickets, or
the repository.

## Step 2 — Find the dataroot path

The dataroot is the Elgg data directory — the folder containing
numbered folders (`1/`, `10000/`, …) plus `icons/` and `cron/`. Its
absolute server path is configured in the old site's
`elgg-config/settings.php` as the `dataroot` value. Open that file in
the StackCP file manager and copy the path.

## Step 3 — Edit and upload the script

Take `tools/dataroot_delta_export.php` and change exactly two lines
before uploading:

```php
const DATAROOT_PATH = '/CHANGE/ME/to/the/elgg/data/directory';
```

becomes the Step 2 path, and:

```php
const ACCESS_KEY = '';
```

becomes the Step 1 key inside the quotes. Upload the edited copy via
the StackCP file manager into the site's web root (the same folder as
the site's `index.php`) under an unguessable name — the examples below
use `xk92export.php`; choose your own. The repository copy keeps its
empty placeholders and is never committed with a real key.

## Step 4 — Ping (sanity check)

Visit, replacing `KEY` with the access key:

```text
https://spiritualfamily.net/xk92export.php?action=ping&key=KEY
```

The JSON response reports the PHP version, whether `dataroot_is_dir`
and `dataroot_readable` are `true`, and free disk space. If
`dataroot_is_dir` is `false`, the Step 2 path is wrong — fix it and
re-ping.

## Step 5 — Scan until done

Visit (the cutoff parameter is optional — see below):

```text
https://spiritualfamily.net/xk92export.php?action=scan&key=KEY
```

The first call stores the cutoff and walks the dataroot for about 20
seconds before returning JSON with `"done":false` and progress
counters. **Reload the same URL again and again**; each visit resumes
where the previous stopped. Keep reloading until the JSON reports
`"done":true` (roughly 5–15 reloads). `matched_files` grows as delta
files are found; note the final figure — the manifest must account for
all of them.

Omitting `&cutoff` defaults to six months before the first scan
request — for the 2026-12-01 run that is ≈2026-06-01, safely earlier
than the recorded ~2026-10-21 VPS transfer, so the delta is complete
by construction (over-inclusion is harmless). An explicit epoch can
still be passed (`&cutoff=1792368000` = 2026-10-19 00:00:00 UTC) to
shrink the match set to the recorded transfer margin.

## Step 6 — Pack until done

Visit `...?action=pack&key=KEY` (same URL pattern) repeatedly. Each
call builds one batch (`delta_batch_0001.zip`, …) and reports its name,
file count, size and md5. Continue until the JSON reports
`"done":true`.

## Step 7 — Save the manifest

Visit `...?action=list&key=KEY`. The JSON lists every batch with its
size and md5. Save this output — it is the verification sheet for the
VPS import (Step 9).

## Step 8 — Download the batches on the VPS

Pull the batches straight onto the VPS over SSH (the VPS has SSH; do
not route the transfer through a PC). For each batch in the manifest:

```bash
mkdir -p ~/sfn-backups/delta && cd ~/sfn-backups/delta && wget -c "https://spiritualfamily.net/xk92export.php?action=download&batch=delta_batch_0001.zip&key=KEY" -O delta_batch_0001.zip && md5sum delta_batch_0001.zip
```

`-c` resumes an interrupted download (the script honors HTTP Range).
Each `md5sum` output must match the manifest's md5 for that batch.

## Step 9 — Verify and extract on the VPS (at the cutover)

Extraction happens during the production cutover window (the revised
Step 7 sequence adopted for Story S1.13: restore the locally-upgraded
database, then complete the dataroot). Verify every batch against the
manifest, then extract into the dataroot volume as the web user
(`-u 33:33`) so the files are created www-data-owned. The command
handles both archive forms the tool may produce. Confirm the volume
name first (`docker volume ls --format '{{.Name}}' | grep fs-dataroot`
— the name below is the one recorded by the 2026-11-30 probe):

```bash
cd ~/sfn-backups/delta && md5sum delta_batch_*
```

```bash
docker run --rm -u 33:33 -v z7fqpfbtv8s4uu8rbbvlt98v_fs-dataroot:/dr -v ~/sfn-backups/delta:/delta:ro alpine:3.23.3 sh -c 'cd /dr && for a in /delta/delta_batch_*; do case "$a" in *.zip) unzip -o "$a" || exit 1 ;; *.tar) tar -xf "$a" || exit 1 ;; esac; done && echo EXTRACTED'
```

Over-inclusion is harmless: extracting a file identical to the one
already on the volume overwrites it with the same content.

## Step 10 — Cleanup

Once the VPS import is verified, delete the uploaded script and the
`.delta_export_state/` directory via the StackCP file manager. The
script contains the access key and the state directory holds the batch
files — neither belongs on a public web server after use.

## Cutoff selection

The cutoff epoch decides which files count as delta. Ground rules:

- Omitting `&cutoff` on the first scan call defaults to six months
  before that request (`DEFAULT_CUTOFF_AGE` in the script) — broader
  than the recorded transfer date, which is the safe direction.
- Set it **at or before** the recorded VPS dataroot transfer date. The
  S1.13 run uses `1792368000` = 2026-10-19 00:00:00 UTC (the recorded
  ~2026-10-21 transfer minus a safety margin).
- Never set it to the newest mtime from a VPS probe: cron logs,
  on-demand-regenerated icons and bot-registration avatars are
  VPS-side noise written after the transfer — they are not upload
  signals and would push the cutoff to "now", exporting nothing.
- Over-inclusion is harmless (extraction overwrites identical
  content); under-inclusion is the only failure mode — err early.
- For a final top-up before the cutover window: `?action=reset`, then
  re-scan with the cutoff set to the epoch the original run's first
  scan started — only files added during the export are packed again.
