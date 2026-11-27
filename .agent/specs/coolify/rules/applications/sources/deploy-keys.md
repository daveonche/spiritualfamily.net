# Applications › Sources › Deploy keys

Source: coollabsio/coolify-docs `content/docs/applications/sources/deploy-keys.mdx` @ main `4445fa9a`.

## What a deploy key is

- One SSH key → one private repository, read-only (clone + fetch only). Use when a Git App cannot be installed or repo-specific access is preferred.

## Create and attach

1. **Keys & Tokens > Private Keys** > **New private key** > **Generate ED25519** or **Generate RSA** (saved immediately); rename via the edit icon to identify the repo; copy **Public key**.
2. Add the public key in the repo's deploy-key/access-key settings; keep write access disabled.
3. Copy the provider's SSH clone URL (`git@github.com:coollabsio/coolify-examples.git`) — never the HTTPS URL for **Private Repository (with deploy key)**.
4. Project > **+ New** > **Private Repository (with deploy key)**; choose server, select the stored key, paste the SSH URL, configure — Smart Scan detects build files and offers environment-template imports before continuing.
5. **Deploy**; confirm clone + requested branch succeed in the deployment log.

## Automatic deployment

- The SSH key provides repository access only. Either a manual Git webhook + **Advanced > Deployment > Auto deploy** → **Deploy on push (webhooks)**, or the authenticated **Deploy Webhook** called from CI after checks pass.
- GitHub: prefer a GitHub App for repo selection + webhook configuration through one integration.

## SSH host keys (Coolify v4.7.0+)

- Coolify checks the Git host's SSH host key on every deployment — no clone from a host pretending to be your Git host. View per application under **Git Source > SSH host keys**.
- GitHub, GitLab.com, Bitbucket Cloud: only provider-published keys accepted (shown as **Published by the provider, used for every deployment**). Other hosts (including submodule hosts): the first deployment saves the key the host sends; later deployments fail if it changes.
- Pre-save a self-hosted key: **Fetch current host key** → compare the fingerprint with the Git host's administrator → **Accept**.
- Key changed: the deployment fails (can be an attack) → confirm with the administrator → **Fetch current host key** → **Accept** only if the fingerprint matches, else **Decline** → redeploy. GitHub/Bitbucket re-fetch reads the providers' official HTTPS endpoints; GitLab.com: compare against docs.gitlab.com.
- Manual edit (**Edit manually**): one `host key-type key` line per key, `[host]:port` for custom SSH ports; hashed hosts and comments unsupported; no manual keys for GitHub/Bitbucket. Removing a saved key: the next deployment saves whatever the host sends then, without a check.

## Key scope and rotation

- Prefer a separate deploy key per repository. If exposed: remove from repo and Coolify, create a replacement, attach under **Git Source**, redeploy.
