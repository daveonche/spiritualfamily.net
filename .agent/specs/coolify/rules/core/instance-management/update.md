# Core › Instance Management › Update

Source: coollabsio/coolify-docs `content/docs/core/instance-management/update.mdx` @ main `7494fb3b`.

## Scope

- Updating Coolify changes the self-hosted Coolify control plane. It does not update the applications, databases, services, or servers you manage with Coolify.
- Coolify Cloud: the Coolify team manages instance updates — you must wait for the Coolify team to update the instance.
- Self-hosted: open **Settings** in the left sidebar, then select **Updates**.

## Before you update

- Create an instance backup (see the instance-backup rule).
- Review the release notes (`https://github.com/coollabsio/coolify/releases`) for the version you plan to install.
- Check for active deployments; they can fail during the update process.
- Updating from a release that uses Soketi → read the reverb-migration rule before you update if you use custom Compose overrides, realtime ports, firewall rules, or Cloudflare Tunnels.

## Back up before an update

- **Settings > Backup > Backup before update > Database backup** (enabled by default) runs the instance backup before dashboard-triggered and automatic updates when the recurring instance backup is configured and enabled; the update waits for the result, and a failed backup prevents the update from starting. Review the failed execution in **Settings > Backup**, fix it, and retry — an S3 upload warning can still leave a successful local backup. A paused backup is skipped even when this option is enabled; if the instance backup is missing or paused, the update proceeds without this step. Create a separate backup and verify you can retrieve it before updating. A direct `upgrade.sh` run always needs a manual backup (see the instance-backup rule). Keep the instance `APP_KEY` separately.

## Choose an update channel

- **Settings > Updates > Channel** sets the versions the instance upgrades to: **Stable** (default; e.g. `4.7.2`, moving `latest`), **Preview** (betas and release candidates, then the stable release), **Nightly** (a build of the next version, twice daily, less testing), or **Custom image** (an explicit tag such as `pr-1234` from `ghcr.io/coollabsio/coolify`). An instance installs the newest version of its channel and of the more stable channels; on Stable the page shows a **Try the next version early** hint about Nightly.
- WARNING: nightly builds can break the instance, including database changes a stable release does not expect — back up first and use Nightly only on an instance you can rebuild. Custom-image installs happen only on **Upgrade now**; automatic updates pause until a channel is selected again; pull-request builds are untested.
- Switching to a more stable channel keeps receiving the old channel's updates until the stable release of the installed version is out. CLI switch: `docker exec coolify php artisan app:update-channel nightly` (accepts `stable`, `preview`, or `nightly`).

## Automatic updates

- Enable **Automatic updates** and set **Update frequency** — Coolify then checks for a new release and installs it automatically when one is available.
- **Enable**: choose **Enabled** under **Automatic updates** (saves immediately; **Update frequency** becomes available). If automatic updates cannot be configured in the dashboard, `AUTOUPDATE` is set in `/data/coolify/source/.env` — configure automatic updates in that file instead.
- **Update frequency**: how often Coolify checks for a new release and installs it if one is available — a cron expression or a preset (`every_minute`, `hourly`, `daily`, `weekly`, `monthly`, `yearly`); default `0 0 * * *` (daily at midnight in the instance timezone). Unavailable when `AUTOUPDATE` is set in `.env`.
- **Check frequency**: how often Coolify checks the versions file on the CDN (`https://cdn.coollabs.io/coolify/versions.json`) and updates the available-version status; Coolify installs an update only when a new version is available; default `0 * * * *` (hourly). **Check now** checks for a new version immediately — it does not install the update.
- During an update, Coolify restarts to apply the new version; the dashboard is unavailable briefly, usually for less than a minute.
- Update notifications: the root team is notified when an automatic update starts, fails, or finishes, through its enabled channels except email; a failure message contains the reason and a link to the update settings. If the new version does not start within 30 minutes, Coolify reports the update as failed.

## Manual update via dashboard

- Open **Settings > Updates**. When a new version is available, Coolify shows **Update available** beside the version number at the top left of the sidebar.
- Click **Upgrade now** in the **Updates** section, or click **Update available** beside the version number — both options open the upgrade modal.
- Review the current and new version in the modal — it also shows the update channel with a **Change channel** link; check that no deployments are pending or running (deployments during the update will fail), then click **Upgrade now**.
- An update can take longer while the configured pre-update backup runs; otherwise it depends on network conditions and server resources. Coolify restarts while applying the update, so the dashboard may be unavailable briefly. If the update fails before the upgrade script starts (e.g. the database backup fails), the modal shows the error.
- If the progress modal remains on **Restart** for more than five minutes, refresh the page — Coolify may have finished updating but failed to reload the page automatically. On **Gateway Timeout** or **Bad Gateway**, wait two minutes before refreshing; if the error remains after refreshing, check the update logs under `/data/coolify/source/upgrade-*`.
- When all update stages are complete, Coolify confirms the new version and reloads the page; if the page does not reload automatically, click **Reload now**.
- The page waits until the database migrations of the new version finish. Until then, the health endpoint `/api/health` returns `503` with `Database migrations are running.`, so a monitor or load balancer that checks it also sees the instance as not ready during the update.

## Manual update via terminal

- Use the Coolify upgrade script to update an existing instance.
- WARNING: do not use `install.sh` to update — on an existing instance it resets ownership and permissions under `/data/coolify`, including managed service data. Use `upgrade.sh` instead.
- Connect to the server that runs the Coolify instance over SSH: `ssh <username>@<server-ip>`.
- Run the upgrade script with the Coolify version you want to install, without a leading `v` — replace `4.3.23` with your target version:

```sh
curl -fsSL https://cdn.coollabs.io/coolify/upgrade.sh | bash -s 4.3.23
```

- For a preview or nightly version, use that channel's upgrade script, e.g. `https://cdn.coollabs.io/coolify/nightly/upgrade.sh`.
- The upgrade script updates configuration files from the versions file on the CDN as part of the process.
- Specify a version: the script writes it to `LATEST_IMAGE` in `.env`, and the Coolify containers use that image tag. Without a version the script installs the `latest` image and writes `LATEST_IMAGE=latest` — a later `docker compose up --pull always` could then install a newer release. Coolify reads its version from the image; the script removes `COOLIFY_VERSION` from `.env` — do not re-add it, because it would override the version Coolify shows and uses for update checks.
- Wait for the script to finish, then open the dashboard and confirm everything is working.

## Verify the update

- Confirm the dashboard is reachable, the expected Coolify version is shown, and your resources are running.
- If the dashboard does not return, review the update logs on the Coolify server — Coolify writes update logs under `/data/coolify/source/` with names such as `upgrade-2026-07-11-12-00-00.log`.
