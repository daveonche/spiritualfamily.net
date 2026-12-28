# Core › Notifications › Events

Source: coollabsio/coolify-docs `content/docs/core/notifications/events.mdx` @ main `7494fb3b`.

## Selection model

- Events are chosen per channel (email, Discord, Telegram, Slack, Pushover, webhook): **Notifications** > select the channel > dropdowns under **Notification events**.
- Groups: **Deployments**, **Resources**, **Backups**, **Scheduled tasks**, **Servers** (**Server** on Email).
- Changing an event for one channel does not change the other channels.

## Deployments

| Setting | When Coolify sends the notification |
| --- | --- |
| Deployment success | An application deployment completes successfully. |
| Deployment failure | An application deployment fails. |

- Pull request preview deployments use the same **Deployment success** / **Deployment failure** selections as regular application deployments.

## Resources

| Setting | When Coolify sends the notification |
| --- | --- |
| Resource status changes | An application, preview, service, or database stops unexpectedly (e.g. after a crash or `docker kill`), or Coolify restarts a container automatically. |
| Restart limit reached | A resource reaches its automatic restart limit and is stopped. |
| Image vulnerabilities | Image scanning finds security problems in the images of your resources. |

### Resource status changes

- When a resource stops unexpectedly, Coolify waits 2 minutes and checks again — the notification is sent only when the resource is still stopped (a resource Docker restarted or a deployment replaced in that time sends nothing).
- A stop, restart, or redeploy you start from Coolify sends no notification; the same resource sends at most one notification in 15 minutes; an automatic restart of the same container (e.g. the proxy) sends at most one per hour.

### Image vulnerabilities

- With container image vulnerability scanning on, two kinds of notifications: an alert right after a scan that finds new problems attackers are using or are likely to use (names the resource and the update that fixes them, or says no fixed version exists yet), and a daily security digest when something changed (resources with new fixable problems, resources needing a check, ignored vulnerabilities whose ignore ends within 7 days, servers whose scans failed 2 days in a row).
- Chat and webhook messages contain no vulnerability IDs; the email lists the problems, at most 10.
- Default: **Image vulnerabilities** on for email, off for the other channels.

## Backups

| Setting | When Coolify sends the notification |
| --- | --- |
| Backup success | A scheduled database backup or storage backup completes successfully. |
| Backup failure | A scheduled database backup or storage backup fails, the local backup succeeds but its S3 upload fails, an enabled backup schedule has no recent run, or a storage backup recovery fails. |

- S3 upload warnings use **Backup failure**: when Coolify creates the local backup but cannot upload its S3 copy, it sends a warning through channels that have **Backup failure** selected — while the upload keeps failing, at most once a day. For a storage backup, the notification says that the upload to the backup storage failed and that the local archive is kept.
- Database backup notifications show what started the backup in **Trigger**: **Scheduled**, **Manual** (**Back up now**), or **Before Coolify update**. Webhooks get it in the `trigger` field.
- See Repeated failures for how often Coolify sends backup failures.

## Scheduled tasks

| Setting | When Coolify sends the notification |
| --- | --- |
| Scheduled task success | A scheduled application or service task completes successfully. |
| Scheduled task failure | A scheduled application or service task fails, or Coolify disables the task because it keeps failing. |

- Coolify disables a scheduled task automatically after 10 failed runs in a row when the first is more than 24 hours old — one notification through **Scheduled task failure**, and the task page shows the reason; enable the task again to clear it.
- A run skipped because the resource has no running container sends no notification and does not count toward the automatic disable.

## Server events

| Setting | When Coolify sends the notification |
| --- | --- |
| Docker cleanup success | An automatic Docker cleanup job completes successfully. |
| Docker cleanup failure | An automatic Docker cleanup job fails. |
| Disk usage warning (**Server disk usage** on Email) | Server disk usage exceeds the threshold configured for that server. |
| Server reachable | A previously unreachable server becomes reachable again. |
| Server unreachable | Coolify cannot reach a server after two consecutive checks, or the SSH host key of a server changed. |
| Server patching | Coolify finds operating system updates during a patch check, or the patch check fails. |
| Traefik proxy outdated | Coolify detects a server running an outdated Traefik version, also when a newer patch version of the running branch is available; one notification per new version, not per check. |

- WARNING: SSH host key changes use **Server unreachable** — Coolify saves the host key on first connection; when the server later shows a different key, channels with **Server unreachable** selected are notified with a link to the server's **Security** page (compare the new key and trust or reset it). At most once an hour per server.
- High-disk alerts default to a 24-hour repeat interval per server; configure the interval under the server's **Advanced** settings.

## Repeated failures

- When a scheduled job keeps failing, Coolify does not notify for each failed run — applies to scheduled tasks, database backups, storage backups, and Docker cleanup:
  1. A notification for the first failure.
  2. At most one failure notification per day while it keeps failing.
  3. The first successful run after a failure notification sends one "works again" notification to the channels that have the failure event selected (e.g. **Backup failure**).
- A failure that Coolify does not send, because no enabled channel has its event selected, does not count toward this limit. After you turn on a channel or an event, the next failure sends a notification.
- Coolify never disables backups or Docker cleanup automatically — they start again by themselves after an outage; only scheduled tasks can be disabled automatically.

## Notifications that are always sent

- Some notifications have no event setting; Coolify sends them through every enabled channel of the team: API token expires soon (within 7 days; a token living 7 days or less is warned 24 hours before), API token sends many failed requests (the token reached the failed-request limit and gets `429` until the failures stop; at most once a day per token), and SSL certificates renewed (resources using them need a manual redeployment).
- These go to every enabled channel except email: automatic updates (root team; start, failure, or finish — a failure message contains the reason and a link to the update settings) and the message that Coolify turned off a channel after failed deliveries.

## Test the selection

- Email uses **Send test** and asks for a recipient address; Discord, Telegram, Slack, Pushover, and webhook channels use **Send test**.
- A test confirms the current channel credentials can deliver a message — it does not trigger or verify every selected event.
- Webhook event identifiers and fields: see the upstream webhook payload reference (`/core/notifications/channels/webhook/payload-reference`).
