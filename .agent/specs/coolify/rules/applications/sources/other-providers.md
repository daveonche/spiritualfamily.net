# Applications › Sources › Other Git providers

Source: coollabsio/coolify-docs `content/docs/applications/sources/other-providers.mdx` @ main `7494fb3b`.

## Source types

- Azure DevOps, Gogs, self-hosted Git servers: **Public Repository** (unauthenticated HTTPS clone URL), **Public Repository + HTTPS credentials** (private repos, v4.6.0+), or **Private Repository (with deploy key)** (SSH clone URL). Gitea/Forgejo/Codeberg → the gitea rule (also has a Gitea / Forgejo App).
- The deployment server must resolve and reach the Git host.

## HTTPS credentials (v4.6.0+; not for github.com)

- Clone a private repo over HTTP(S) with **Git Source > HTTPS credentials**: **Username** (some hosts accept any username with a token, e.g. Azure DevOps) + **Password or token** (read access). Sent only to the host of the repository URL; never shown once saved. GitHub repos: use a GitHub App or deploy key instead.
- Flow: create **Public Repository** with the bare HTTPS URL → **Check repository** fails (Smart Scan cannot read a private repo) → enter **Branch** + pick the **Build pack** yourself → **Continue** but do NOT deploy yet → add credentials under **Git Source** → **Save changes** → deploy; verify clone + commit in the log.
- Replace: enter a new value + save. Remove: **Remove credentials**. API: `git_https_username` + `git_https_password` on `POST /api/v1/applications/public` / `PATCH /api/v1/applications/{uuid}`; `git_https_password: null` removes; the API never returns them.

## Git servers with a private CA

- When the Git server uses a certificate from a private CA, add that CA to the trusted certificates of the server that builds the application: the deployment server, or the build server when the application uses one.
- The deployment helper container adds that server's CA bundle to the CAs of git, curl, and Git LFS, so HTTPS clones work with certificate verification on.
- Upgrade from Coolify v4.7.6 or earlier: before v4.7.7, git and curl in the helper container did not trust the server CA bundle, so HTTPS clones from a private-CA Git server failed with certificate errors. Git LFS trusts the bundle since Coolify v4.7.0.

## Automatic deployments

- Coolify's manual provider webhooks handle provider-specific payloads/signatures only for GitHub, GitLab, Bitbucket, Gitea.
- Other providers: call **Deploy webhook URL** from the provider's CI/workflow after required checks pass:

```bash
curl --fail --request POST "$COOLIFY_WEBHOOK" \
  --header "Authorization: Bearer $COOLIFY_TOKEN"
```

- Store the webhook URL + API token as protected CI secrets.

## Preview deployments

- Automatic PR previews need a supported provider event format; otherwise use the Coolify API, a CI deployment webhook, or manual previews.
- Before production reliance: test the clone, one manual deployment, one automated deployment.
