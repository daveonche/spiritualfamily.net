# Core › Notifications › Channels › Webhook › Payload reference

Source: coollabsio/coolify-docs `content/docs/core/notifications/channels/webhook/payload-reference.mdx` @ main `7494fb3b`.

## Common fields (every payload)

| Field | Type | Meaning |
| --- | --- | --- |
| `success` | boolean | `true` success events; `false` failures and alerts |
| `event` | string | Machine-readable event identifier |
| `message` | string | Human-readable summary |

- Requests: JSON `POST`, `Content-Type: application/json`.

## Application deployments

- `deployment_success` / `deployment_failed`: + `application_name`, `application_uuid`, `deployment_uuid`, `deployment_url`, `project`, `environment`, `fqdn` (only when the app has a domain; may be absent from either type).
- PR preview deployments add `pull_request_id` + `preview_fqdn`.
- `status_changed`: an application, preview, service, or database stopped unexpectedly and is still stopped after 2 minutes (a stop from Coolify sends nothing) — `success: false`, `message: "Resource stopped"`, `status: "exited"`, + `application_name`, `application_uuid`, `resource_name`, `resource_uuid`, `url`, `project`, `environment`, `fqdn`; no `deployment_uuid`. `resource_name`/`resource_uuid` identify the stopped resource of any type; `application_name`/`application_uuid` repeat the same values for existing receivers.
- `restart_limit_reached`: Coolify stopped the app at the automatic restart limit — + `restart_count`, `max_restart_count`, `url`.

## Database backups

- `trigger` tells what started the backup: `scheduled`, `manual` (**Back up now**), or `before_update` (the backup before a Coolify update).
- `backup_success` / `backup_failed`: + `database_name`, `database_uuid`, `database_type`, `frequency`, `trigger`, `url`; failed adds `error_output`.
- `backup_success_with_s3_warning`: local backup succeeded, S3 upload failed — `success: true` + `database_name`, `database_uuid`, `database_type`, `frequency`, `trigger`, `s3_error`, `s3_storage_url` (only when available), `url`.

## Storage backups

- `volume_backup_success`: sent when a storage backup creates its archive — `success: true`, `message: "Storage backup successful"`, `resource_name`, `storage`, `frequency`, `warning` (`null` or the warning text), `upload_failed`, `url`.
  - `upload_failed` is `true` when the archive was created on the server but the upload to the backup storage failed: the local archive is kept, `message` is `Storage backup upload failed`, and `warning` contains the error. For another warning, `message` is `Storage backup succeeded with a warning`.
  - A storage backup with a warning, or whose upload to the backup storage failed, uses the **Backup failure** selection instead of **Backup success**.
- `volume_backup_failed`: sent when a storage backup fails — `success: false`, `message: "Storage backup failed"`, `resource_name`, `storage`, `frequency`, `error_output`, `url`.

## Scheduled tasks

- `task_success` / `task_failed`: + `task_name`, `task_uuid`, `output`, `url`; `application_uuid` for application-level tasks, `service_uuid` for service-level tasks. `task_failed` fires on the first failure, then at most once a day while it keeps failing, and adds `consecutive_failures` (e.g. `3`).
- `task_disabled`: sent once when Coolify disables a task after 10 failed runs in a row whose first failure is more than 24 hours old — uses the **Scheduled task failure** selection; + `task_name`, `task_uuid`, `output`, `consecutive_failures` (`10`), `application_uuid`, `url`; conditional fields as for `task_failed`.

## Docker cleanup

- `docker_cleanup_success` / `docker_cleanup_failed`: + `server_name`, `server_uuid`, `url`; success adds `cleanup_message`, failure adds `error_message`.

## Recovery events

- Sent once on the first successful run after Coolify sent a failure notification for a scheduled job; each uses the failure event's selection (e.g. **Backup failure**).
- `task_recovered` (scheduled task): + `task_name`, `task_uuid`.
- `backup_recovered` (database backup): + `database_name`, `database_uuid`, `backup_uuid`.
- `volume_backup_recovered` (storage backup): + `backup_uuid`.
- `docker_cleanup_recovered` (Docker cleanup): + `server_name`, `server_uuid`.
- Shape: `success: true`, `event`, `message` (e.g. `Database backup for my-database works again.`), the extra fields, and `url` (only when available).

## Server events

- `server_reachable` / `server_unreachable`: + `server_name`, `server_uuid`, `url`.
- `server_ssh_host_key_changed`: the server's SSH host key no longer matches the key Coolify trusts — uses the **Server unreachable** selection; + `server_name`, `server_uuid`, `url` (opens the SSH host key section of the server's **Security** page).
- `high_disk_usage`: + `disk_usage`, `threshold` (integer percentages), `url`.
- `server_patch_check`: + `total_updates`, `os_id`, `package_manager`, `updates` (array), `critical_packages_count`, `url`.
- `server_patch_check_error`: + `os_id`, `package_manager`, `error`, `url`.
- `traefik_version_outdated`: + `affected_servers_count`, `servers[]` — each: `name`, `uuid`, `current_version`, `latest_version`, `update_type` (`patch_update` | `minor_upgrade`), `upgrade_target` (minor_upgrade only), `newer_branch_target`/`newer_branch_latest` (when a newer major/minor branch exists).

## Container events

- `container_restarted`: Coolify restarted a container automatically (e.g. the proxy) — uses the **Resource status changes** selection; `success: true` + `container_name`, `server_name`, `server_uuid`, `url` (only when available); the same container sends at most one event per hour. (`container_stopped` no longer exists — unexpected stops are covered by `status_changed`.)

## Image vulnerabilities

- Both events use the **Resources > Image vulnerabilities** selection and contain no vulnerability IDs.
- `image_exploited_problem`: sent right after a scan finds new problems in a resource that attackers are using or are likely to use — `success: false` + `resource_name`, `resource_uuid`, `url`, `status` (`update_now` | `check_needed` | `no_fix`), `message` (the status as text: `Update now` / `Check needed` / `No fix yet`), `text`, `action` (the update fixing the most problems, or `null`).
- `image_vulnerabilities_digest`: the team's daily security digest, sent only when something changed — `success: false` + `resources[]` (each: `name`, `uuid`, `url`, `status` e.g. `update_now`/`update_available`/`check_needed`, `action`), `ignores_ending` (`true` when an ignored vulnerability's ignore ends within 7 days), `servers_failing[]` (each: `name`, `url` — scans failed 2 days in a row).

## Always-sent events

- No event setting — Coolify sends these to every enabled webhook.
- `api_token_failing`: a team API token reached its failed-request limit (Coolify answers with `429` until the failures stop); at most once a day per token — `success: false` + `token_name`, `failed_requests` (the configured limit), `last_request` (e.g. `GET /api/v1/applications → 403`), `url` (the API tokens page).
- `general`: a general message (e.g. an automatic Coolify update to the root team, or that Coolify turned off a notification channel) — `url` is the instance URL; `success` is `false` for failure messages (e.g. `Automatic update failed: ...`).

## Test

- `test`: sent by **Send test** in the dashboard — `success: true`, `event: "test"`, `message`, `url`.
