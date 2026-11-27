# Core › Networking › Proxy › Traefik › TLS certificates

Source: coollabsio/coolify-docs `content/docs/core/networking/proxy/traefik/tls-certificates.mdx` @ main `4445fa9a`.

## Scope

- **Servers > [server] > Proxy > TLS Certificates** views certificates stored in Traefik's `acme.json` — this page manages Traefik ACME storage only. For certificates you provide yourself, see `custom-ssl-certs.md`.

## Delete a certificate

- Review the domains a certificate covers before deleting. Deleting the entry removes it from local ACME storage; it does NOT revoke the certificate at the certificate authority.
- After a change Coolify indicates the proxy needs a restart — restart to apply the updated storage. Traefik may need to obtain a replacement certificate for domains that still require one.

## Delete unused certificates

- Traefik renews every certificate in `acme.json` — also when no route uses its domain any more — until you delete the certificate and restart the proxy.
- A certificate shows **Not used** when no route of the proxy and no resource on the server uses one of its domains; Coolify checks container Traefik labels, the proxy and dynamic configuration files, and the domains of the server's resources, including stopped resources.
- Procedure: **Delete unused** (the button shows the count) > review the listed domains > **Delete Certificates** > restart the proxy.
- Coolify saves an `acme.json` backup first — undo via Restore ACME storage.

## Restore ACME storage

- Coolify backs up `acme.json` before every change and retains the last 10 backups; on the same page choose a backup to restore or delete.
- Restoring replaces the ACME storage file and can affect several certificates — review the backup before confirming, and restart the proxy when Coolify indicates it is required.
