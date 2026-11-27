# Core › Notifications › Channels › Email

Source: coollabsio/coolify-docs `content/docs/core/notifications/channels/email.mdx` @ main `4445fa9a`.

## Provider paths

Configure at **Notifications > Email**. A team can use only one email path at a time:

| Provider | Availability | What you need |
| --- | --- | --- |
| Use hosted email service | Coolify Cloud | No provider credentials. |
| Use system-wide settings | Self-hosted only | A working email provider under **Settings > Email**. |
| SMTP | Cloud and self-hosted | One or more SMTP servers, each with a sender, host, port, encryption, and optional authentication details. |
| Resend | Cloud and self-hosted | A Resend API key, a sender name, and a sender address. |

- Only one provider sends the team's email. Under **Email provider**, select **None**, **SMTP**, or **Resend**. When you change **Email service**, Coolify turns off the team's SMTP or Resend provider; after changing back to **Use team email settings**, select the provider again.
- **Use system-wide settings** appears only on self-hosted Coolify and uses the provider configured under **Settings > Email** for the instance; when the instance has a notification sender, team notifications come from that sender. Coolify Cloud shows **Use hosted email service** instead; Cloud users do not configure the instance-wide provider.

## Before you start

- SMTP: copy host, port, encryption method, username, and password from the provider; confirm it permits the sender address you want to use.
- Resend: verify your sending domain in Resend and create an API key.
- System-wide: configure and test the instance provider first — requires access to the self-hosted instance settings.

## Use the hosted or system-wide provider

- The dashboard shows the option for the Coolify deployment type; it does not show both together.
- Self-hosted: as instance administrator, open **Settings > Email**, select **SMTP** or **Resend** next to **Email delivery**, enter its settings, and save; optionally set a notification sender for team notifications. Use **Send test** on the instance settings page — continue only after that test arrives. Then for the team set **Email service** to **Use system-wide settings**: it uses the instance provider and sender, and team members cannot change them from the Notifications page. Choose events, then **Send test** to an accessible recipient. Changing the instance-wide provider affects every team that reuses it.
- Cloud: set **Email service** to **Use hosted email service** (no SMTP host, password, or Resend key), select events, **Send test** to an accessible recipient, and confirm arrival before relying on the channel for operational alerts.

## Configure team SMTP

- Set **Email service** to **Use team email settings**; under **Email provider**, select **SMTP** — the page shows the settings of the server in the **SMTP server** list (the first is named `Default`).
- Optionally **Add server**: enter a **Name**, optionally select a **Template** (fills **Host**, **Port**, **Encryption**; available for PostShiba, Amazon SES us-east-1, Brevo, Gmail, Mailgun, Mailjet, Microsoft 365, Postmark, Proton Mail, Resend, SendGrid, Zoho Mail), then enter the settings.
- Settings — **Sender**: **From name** (required) and **From address** (required; must be on a domain that server can send from). **Connection**: **Host** (required; Coolify checks it — see SMTP host checks), **Port** (required; common `587`, `465`, `25`), **Encryption** **StartTLS** / **TLS / SSL** / **None**. **Authentication**: **Username** (empty only for a login-free relay; required when the host matches a template) and **Password** (required when a username is set). **Advanced**: **Timeout** (optional, seconds) and **EHLO domain** (optional; empty = system default).
- Check the values against the provider's documentation — a mismatched port and encryption option prevents Coolify from connecting.
- **Save changes** — Coolify turns on SMTP and turns off Resend; until complete settings are saved the page shows **Not active yet**. A required field left empty fails with e.g. `From Address is required.`
- WARNING: choose **None** only when the provider explicitly requires it and the connection stays on a trusted network; prefer an encrypted option supported by the provider.

## Configure Resend

- Create an API key in the Resend dashboard and verify the domain Coolify will send from.
- Set **Email service** to **Use team email settings**; under **Email provider**, select **Resend**.
- Enter the **Resend API key**, **From name**, and **From address** — all three required; the address must be on a domain verified in Resend.
- **Save changes** — Coolify turns on Resend and turns off SMTP.
- Resend has its own sender — it does not use the SMTP servers' sender. API: set it with `resend_from_name`/`resend_from_address` in a `PATCH` to `/api/v1/notifications/email`; upgrading from pre-v4.7.0 copies the old shared sender into these fields.

## Manage more than one SMTP server

- A team can save more than one SMTP server, each with its own sender; Coolify sends through the server shown in the **SMTP server** list.
- **Add a server**: **Add server** > **Name** (+ optional **Template**) > **Add server** > enter the settings > **Save changes** — the previous server stays in the list; **Cancel** discards the new one.
- **Switch servers**: select another server in the list — saved immediately. **Rename**: the edit icon next to the list > new **Name** > **Save**. **Delete**: the delete icon — the next server is used; the only server cannot be deleted (to stop using SMTP, select another provider).

## SMTP host checks

- Coolify checks the **Host** of a team SMTP server when you save a new host and again before each email; it connects only to the checked address, so a later DNS change cannot redirect the connection.
- Public address: accepted (Cloud and self-hosted). Private-network addresses (`10.0.0.0/8`, `192.168.0.0/16`) and Docker service names: accepted self-hosted, refused on Cloud. Loopback (`localhost`, `127.0.0.1`): refused unless an instance administrator allows it (self-hosted); always refused on Cloud. Link-local (`169.254.0.0/16`, cloud metadata): always refused.
- To allow a refused internal host on self-hosted, an instance administrator adds it to **Allowed internal targets** (a loopback host also needs **Localhost targets** = **Allowed**).
- Refusal errors explain why (e.g. `The SMTP host points to a local or private address that is not allowed.` — with a link to the setting for admins); unresolvable host: `The SMTP host could not be resolved.`
- These checks apply to team SMTP servers only — the instance email settings under **Settings > Email** do not use them.

## Choose events and verify delivery

- Under **Notification events**, select the events to send by email — see the notification-events rule for each trigger.
- **Send test**, enter a recipient address you can access, and send; confirm the message arrives. If not, check the provider's activity logs, sender verification, SMTP port access, and spam folder.

## Include commit details in deployment emails

- Off by default. Enable under **Notifications > Email** > **Include commit details in deployment emails** below **Notification events** — saved immediately; only team admins and owners can change it.
- When on, deployment success/failure emails show: **Commit** (first 7 characters of the SHA, linked to the Git provider's commit page when Coolify can build the link — from the Git source URL or the HTTP(S)/SSH repository URL; Bitbucket uses the `/commits/` path; otherwise plain text), the branch after the SHA (e.g. `on main`; preview deployments show no branch), and the **Commit message** as plain text (no Markdown/HTML rendering; messages over 1,000 characters shortened).
- No commit SHA and no message → no commit block (e.g. deployments using `HEAD`).
- Email only — Discord, Telegram, Slack, Pushover, and webhook notifications do not use it. API: `deployment_commit_details_email_notifications` (`true`/`false`) in a `PATCH` to `/api/v1/notifications/email` (needs `write`); `GET` returns the current value.

## Troubleshoot email delivery

1. Confirm **Email service** and **Email provider** show the provider you want and the page does not show **Not active yet** — **Send test** is available only after you save a provider.
2. For SMTP, confirm the **SMTP server** list shows the server you want; compare its host, port, and encryption with the provider's current settings, and confirm the Coolify server can make outbound connections on that port.
3. If Coolify refuses the SMTP host, read the error and see SMTP host checks.
4. Check whether the provider requires the **From address** or its domain to be verified.
5. Check the provider's delivery or activity logs — an accepted request can still be rejected later because of sender policy or recipient filtering.
6. Check the recipient's spam or junk folder.
7. When using the self-hosted system-wide provider, send a test from **Settings > Email**; if that test also fails, fix the instance provider before troubleshooting the team channel.
