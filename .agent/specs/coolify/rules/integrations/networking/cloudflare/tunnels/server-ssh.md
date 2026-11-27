# Integrations › Networking › Cloudflare › Tunnels › Server SSH

Source: coollabsio/coolify-docs `content/docs/integrations/networking/cloudflare/tunnels/server-ssh.mdx` @ main `4445fa9a`.

## Purpose

- Connect a remote server to Coolify over SSH through a Cloudflare Tunnel: hides the server IP, allows closing SSH ports, works without a static public IP (manual setup).
- NOT needed for the server Coolify itself runs on — Coolify already has root access there.
- These tunnels carry SSH traffic only — application HTTP traffic uses the separate resource tunnel configuration (all-resource rule).

## Choose the setup method

- **Managed API**: Coolify creates the tunnel, SSH route, DNS record, and connector using a Cloudflare API token.
- **Existing tunnel**: create the tunnel and route in Cloudflare, then let Coolify install the connector using its tunnel token.
- **Manual**: install and configure the connector yourself, then mark the setup complete in Coolify.

## Prerequisites (all methods)

1. **Keys & Tokens > Private Keys > New private key** → **Generate ED25519**/**Generate RSA** (saved immediately); name it; copy the **Public key**.
2. SSH into the remote server: `echo "<public key>" >> ~/.ssh/authorized_keys`.
3. **Servers > New server > IP address or domain**: name, description, the server's public IP, **Port** (advanced), **User** with root privileges, the private key → **Continue**.
4. **Validate connection** — Coolify logs in and prepares everything; the server page shows all checks green. The managed-API and existing-tunnel methods install the connector over this SSH connection — keep direct access available until the tunnel connection is verified.

## Managed API (Coolify creates and manages the tunnel)

1. Create a Cloudflare API token with: **Account > Cloudflare Tunnel > Edit** (the account owning the hostname's zone), plus **Zone > DNS > Edit** and **Zone > Zone > Read** (the zone containing the SSH hostname).
2. Coolify **Keys & Tokens > Integration Tokens** > add the Cloudflare token, select the **DNS** and **Cloudflare Tunnel** capabilities (selecting the tunnel capability also requires DNS), validate, and save it in the team that owns the server.
3. Server page > **Cloudflare Tunnel** > select the saved token (or add one from the form) > enter the **SSH hostname** (e.g. `ssh.example.com`, without a protocol; must belong to a zone the token can manage) > **Set up tunnel** > follow the process output.
4. Coolify creates or reuses its server-specific tunnel, configures the hostname to forward to the server's SSH port, creates the DNS record, and installs the connector; it then uses the SSH hostname for this server connection.
5. A conflicting DNS record on the hostname → Coolify shows the current value and asks whether to replace it — review the hostname's existing use before confirming **Replace DNS record**.
6. Validate the connection and confirm the tunnel is healthy before restricting direct SSH access; if token validation or setup fails, check all three provider permissions, the accessible zones, and the server's initial SSH connection.

## Disable a managed tunnel

- Server's **Cloudflare Tunnel** page > **Disable Cloudflare Tunnel** > review the confirmation and enter the requested text. Coolify removes the managed tunnel and the DNS record it created, and restores the previous server IP when saved — otherwise restore the direct address yourself. Ensure direct SSH is reachable before disabling so server management can continue.

## Existing tunnel (Coolify installs the connector)

1. Cloudflare: **Networking > Tunnels > Create tunnel** > Docker option > copy the token (`eyJ...`).
2. Server page > **Cloudflare Tunnel** > expand **Use an existing tunnel with its tunnel token** > enter the **Tunnel token** + **SSH domain** → **Configure tunnel**; confirm cloudflared shows healthy in Cloudflare.
3. Tunnel > **Configure** > **Routes** > **Add route** > **Published Application**: subdomain (e.g. `helixa`), domain, path empty, **Service URL** `ssh://localhost:22` (the server's actual SSH port when different).
4. Coolify automatically rewrites the server IP to the SSH domain; if not, change it manually under the server's **General**.

- The SSH port can be closed on the server afterward.

## Manual setup (no public IP required)

1. Create the private key in Coolify and add its public key to the server's `authorized_keys` (steps 1–2 above).
2. **Servers > New server**: enter the **SSH domain** (e.g. `helixa.shadowarcanist.com`) as the address, port, user, key → **Continue**.
3. Server > **Cloudflare Tunnel**: complete the tunnel installation + route configuration in the following steps BEFORE marking the manual setup complete.
4. Cloudflare: create the tunnel; run the `docker run` command ON the remote server (add `-d` to keep cloudflared running after the terminal closes).
5. Route: **Published Application** → subdomain, domain, **Service URL** `ssh://localhost:22`.
6. Back on the server's **Cloudflare Tunnel** page: unvalidated server → **mark a manual configuration as complete**; already validated → **I configured the tunnel manually** under **Manual setup**.
7. **General > Validate connection**; Coolify logs in and prepares the server.

## Known issue: existing DNS record

- Cloudflare will not update an existing DNS record for the hostname: create a **CNAME** record (name = the subdomain) → `<tunnel-id>.cfargotunnel.com`, proxy status **Proxied**.
