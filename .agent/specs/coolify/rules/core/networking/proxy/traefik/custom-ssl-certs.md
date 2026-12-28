# Core › Networking › Proxy › Traefik › Custom SSL certificates

Source: coollabsio/coolify-docs `content/docs/core/networking/proxy/traefik/custom-ssl-certs.mdx` @ main `7494fb3b`.

## When

- Traefik normally obtains certificates through the `letsencrypt` resolver; use a custom certificate when a private CA, an organization-managed certificate, or another workflow must terminate TLS at Traefik.
- The certificate + private key must exist on EVERY server whose Traefik serves the domain.

## Prepare the files

- PEM-encoded certificate including required intermediates; matching UNENCRYPTED private key.
- Copy over an encrypted connection, restrict permissions, never commit to a repository or paste into the Coolify dashboard.
- `sudo install -d -m 700 /data/coolify/proxy/certs`; copy both files (e.g. `scp /path/example.com.crt root@<server>:/data/coolify/proxy/certs/example.com.crt` + the `.key`); `sudo chmod 600 /data/coolify/proxy/certs/example.com.key`.
- Coolify mounts `/data/coolify/proxy/` at `/traefik/` inside the Traefik container.

## Add the dynamic TLS configuration

- **Servers > server > Proxy > Dynamic Configurations** → **Add** → e.g. `custom-certificates.yaml`:
  - `tls.certificates`: `- certFile: /traefik/certs/example.com.crt`, `keyFile: /traefik/certs/example.com.key`
- Save. Traefik watches the dynamic configuration directory and selects a matching certificate by subject alternative names when a request arrives.

## Renew a custom certificate

- Stage the renewed certificate chain and its matching private key under new filenames. Update the watched dynamic TLS YAML once so that `certFile` and `keyFile` both point to the staged pair.
- If you keep the filenames, replace both files first and then touch the dynamic YAML on the host so Traefik reloads it. Keep the old pair available until verification succeeds.

## Verify

- Check each origin directly. Replace the example IP with the origin address and send the actual domain as the TLS server name (SNI). Compare the SHA-256 fingerprint and expiry to the renewed certificate:

```bash
openssl s_client -connect 192.0.2.10:443 -servername example.com </dev/null 2>/dev/null \
  | openssl x509 -noout -fingerprint -sha256 -dates -ext subjectAltName
```

- If Traefik serves another certificate: confirm the certificate covers the requested hostname; inspect **Proxy > Logs** for file/key parsing errors.

## Stop Let's Encrypt requests

- With default settings Coolify still adds the `letsencrypt` resolver to the route, but Traefik does not request a certificate when a loaded certificate covers all domains of the route — the custom certificate is used.
- To remove the resolver from the routes, set the certificate resolver to **None** on the resource, or clear it for the whole server. Necessary if you removed the `letsencrypt` resolver from the Traefik configuration, or if you use a default certificate (`tls.stores.default.defaultCertificate`) that does not match the domain.
