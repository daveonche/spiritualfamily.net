# Core › Security › Credentials › SSH Keys

Source: coollabsio/coolify-docs `content/docs/core/security/credentials/ssh-keys.mdx` @ main `4445fa9a`.

## Scope

- Coolify uses SSH private keys to connect to servers without passwords and to access private Git repositories through deploy keys. Keys belong to the active Coolify team and can be reused by resources in that team.
- WARNING: use keys without a passphrase — Coolify must use SSH keys without an interactive prompt; do not add a passphrase or a second-factor prompt to a key used by Coolify.

## How Coolify uses a key pair

- Coolify stores and uses the **private key** when it starts an SSH connection.
- You add the matching **public key** to the server account's `~/.ssh/authorized_keys` file or to the Git provider as a deploy key.
- The public key does not grant access without its matching private key — never copy the private key to a managed server or Git repository.

## Create an SSH key

- **Keys & Tokens** in the main sidebar > **Private Keys** > **New private key**.
- Generate in Coolify: select **Generate ED25519** for the default choice — use **Generate RSA** only when the target system does not accept ED25519 keys (Coolify generates 4096-bit RSA keys). Coolify generates and saves the key immediately; select its **Edit** icon to review the public key or change the name to identify its purpose (e.g. `production-servers`), then **Save changes**.
- Import an existing key: select **Add manually**, then paste the complete private key into **Private key**, including its `BEGIN` and `END` lines — Coolify validates the private key and derives the matching **Public Key**. Enter a recognizable name and optional description > **Continue**. Do not import a passphrase-protected key — Coolify cannot answer an interactive passphrase prompt during deployments or server checks.
- Accepted key types (OpenSSH or PEM format, key starts with `-----BEGIN`): Ed25519; ECDSA (`nistp256`, `nistp384`, `nistp521`); RSA with 2048 bits or more. Rejected: DSA keys, RSA under 2048 bits, other ECDSA curves, public keys, and certificates. Convert a PuTTY key (`.ppk`) to OpenSSH first (PuTTYgen: **Conversions > Export OpenSSH key**).
- Coolify rejects invalid private keys, keys with a passphrase, and duplicate keys in the active team; the error names the rule the key fails. Keys added before these checks keep working and can still be renamed — replace a weak key with **Rotate key** (moves its servers to a new Ed25519 key).

## Authorize the public key on a server

- Add the public key to the account Coolify will use for SSH — the following commands use `root`; replace it with the configured non-root account when needed.
- Copy the public key: **Keys & Tokens > Private Keys** > the key's **Edit** icon > copy **Public key**.
- Connect from a trusted terminal with an existing administrative method — `ssh root@<server-ip>`; if SSH uses another port, add `-p <ssh-port>`.
- On the server, run:

```sh
mkdir -p ~/.ssh
chmod 700 ~/.ssh
nano ~/.ssh/authorized_keys
```

- Paste the complete public key on its own line, save the file, then run:

```sh
chmod 600 ~/.ssh/authorized_keys
```

- Do not remove the key used by your current SSH session until the new Coolify connection has been verified.
- For server requirements and firewall rules, follow the upstream OpenSSH guide (`/core/infrastructure/servers/openssh`).

## Select and verify a server key

- New server: select the key in the **Private Key** field while following the upstream Add Server guide (`/core/infrastructure/servers/add-server`).
- Connected server: **Servers** > select the server > **Private Key** in the server settings > find the authorized key > **Use this key** > **Check connection**.
- The change is verified when Coolify reports that the server is reachable. If the check fails, restore the previously working key selection and confirm that the new public key is in the configured SSH user's `~/.ssh/authorized_keys` file.

## Use a key for a private Git repository

- When creating an application from a private repository through a deploy key, select or create a private key in Coolify and add its public key to the repository's deploy-key settings.
- Repository access and server access are separate — adding a public key to a Git provider does not authorize that key on a server, and adding it to `~/.ssh/authorized_keys` does not grant repository access.
- Use a dedicated key when you want to rotate or revoke repository access without affecting server connections.

## Rotate an SSH key

- **Rotate key** moves every server that uses a key to a new key: Coolify adds the new public key to `~/.ssh/authorized_keys` on each server, so the servers do not need manual changes.
- Start: **Keys & Tokens > Private Keys** > the key's **Edit** icon > **Rotate key** (shown only when a server uses the key) > **New key type**: **Ed25519** (recommended) or **RSA 4096** for hosts that do not accept Ed25519 (e.g. FIPS hosts) > **Rotate key** in the dialog.
- Coolify creates the new key with the old name plus `(rotated <date>)`; per server it adds the new public key, logs in with the new key, and moves the server to it — if the new key cannot log in, Coolify removes it from the server again and the server stays on the old key.
- Per-server status: **Moved** (uses the new key), **Failed** (stays on the old key; the message shows the reason), **Old key not found** (not in `authorized_keys` — add the new public key on the server yourself), **Unreachable** (could not connect, or the server is disabled), **Transferred** (another Coolify instance manages the server now). **Rotate again** retries the servers still on the old key with the same new key.
- Coolify removes the old public key from each moved server after at least one hour (or after the server's deployment timeout if longer); deployments, backups, and scheduled tasks started before the rotation can finish with the old key.
- Applications and Git sources stay on the old key — move them to another key yourself; when nothing uses the old key, the dialog shows **Delete old key**.
- Deleting a private key in Coolify does not remove its public key from servers — rotate before deleting, or select the SSH key option when removing a server.
- For a Git deploy key: create a new key, add its public key to the repository, update the application, verify with a deployment, then remove the old deploy key from the Git provider.

## Delete unused keys

- The **Private Keys** list marks a key **Unused** when no server, application, GitHub App, GitLab App, Gitea App, or SFTP backup storage references it; the key's **Used by** list shows the servers, applications, and Git apps using it.
- Open an unused key > **Delete** to remove it; select **Delete unused keys** on the list page to remove all keys currently marked unused for the active team.
- Coolify prevents its safe-delete operation from removing a key that is still referenced — remove or replace every dependency before deleting the key.

## Security and storage

- Only team administrators and owners can create, change, or delete private keys. Give each key a purpose-specific name and avoid sharing one key across unrelated environments.
- Coolify encrypts the private-key value stored in its database. On a self-hosted instance, Coolify also writes the key to its SSH key storage with restrictive file permissions so the SSH client can use it; every hour Coolify deletes key files that nothing uses and that did not change for one day, and writes a key file again when it needs it. Protect the Coolify database, `/data/coolify/source/.env`, `/data/coolify/ssh/keys/`, and instance backups as privileged recovery material.
- For a self-hosted instance migration, follow the upstream Restore Coolify guide (`/core/backup-and-recovery/instance-restore`) so the database, encryption key, and SSH key files remain consistent.
