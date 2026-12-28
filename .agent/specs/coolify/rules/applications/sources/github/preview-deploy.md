# Applications › Sources › GitHub › Preview deployments

Source: coollabsio/coolify-docs `content/docs/applications/sources/github/preview-deploy.mdx` @ main `7494fb3b`.

## Behavior

- Pull requests deploy separately from production as a separate container, `<uuid>-pr-<id>`, on the domain from the preview URL template. Production keeps running. With a GitHub App, Coolify comments on the PR and updates the comment with the status and preview link.
- Coolify removes the automatic preview after the PR is merged or closed; it removes the preview containers and the networks and volumes that Coolify created for it, while the GitHub comment stays.
- PRs already open when previews were enabled are NOT auto-deployed: **Load Pull Requests**, then **Deploy** per required PR.

## Domains

- **Preview URL Template**: `{{random}}` and `{{pr_id}}` placeholders.
- Wildcard DNS FIRST: `A`/`AAAA` record for `*.preview.example.com` pointing at the deployment server before using `https://123.preview.example.com`.

## Who can deploy

- **Enable preview deployments** turns previews on.
- **PR deployment access**: **Repository members only** blocks fork pull requests unless the author is a repository owner, member, or collaborator; **Public (fork PRs allowed)** allows public contributors to trigger previews.
- **PR deployment access** applies only while preview deployments are enabled. When they are disabled, a preview you deploy by hand is deployed as **Repository members only**, and a preview that a webhook queued before you disabled them does not start.
- PR code is untrusted — keep **Repository members only** unless you accept the risk of running contributor code on your server.

## Scoped secrets

- **Production Environment Variables** apply to the main deployment; **Preview Deployment Environment Variables** apply to pull-request and merge-request deployments. Creating a production variable can also create a preview entry with the same value.
- With **Public (fork PRs allowed)**, a preview does not get preview variables whose value equals the production value after resolving shared variables (for example `{{team.API_KEY}}`). The deployment log lists the withheld keys; give such a variable its own preview value.
- With **Repository members only**, a preview that has at least one runtime preview variable falls back to production runtime values for keys without a preview entry. A public preview does not get this fallback. Previews marked to keep production values from before Coolify v4.5.1 keep the trusted-preview behavior. The fallback applies only at runtime.
- Give previews explicit, limited non-production values for databases, storage, and external services. Deleting a preview variable can expose its production runtime value through the fallback; review the deployment log for keys Coolify withheld.

## Preview files on the server

- Each preview has its own folder next to the application folder: `/data/coolify/applications/<uuid>-pr-<id>`. It keeps its Compose file, its `.env` file, and — with **Preserve repository during deployment** — its pull-request checkout.
- A preview never replaces the repository files or the `.env` file of production. Deleting the preview removes its folder; deleting the application with **Permanently delete all configuration files from the server.** selected also removes the preview folders.

## Docker Compose file of a preview

- A preview of a Docker Compose application deploys the Compose file of its pull request when all of these apply: **PR deployment access** is **Repository members only**; the pull-request branch is in the same repository, not a fork; Coolify received the PR through a webhook or **Load Pull Requests**; **Advanced > Docker compose > Compose deployment** is not **Raw (deploy file as-is)**.
- The PR file changes only that preview; it does not change the application's variables or file storages. `include` entries resolve the same way as for production.
- Otherwise (e.g. a public preview or a preview created through the API), the preview uses the Compose file of the base branch; the deployment log tells why.

## Preview container labels

- A preview container gets its own proxy labels for the preview domain, plus the application's custom container labels that are not Traefik, Caddy, or `coolify.` labels (for example a `logging` label). Labels that route production domains are left out.
- To protect previews with a password, use **HTTP Basic Authentication** instead of proxy labels.

## Automated comments

- Deployment status + domain comments (updated on state change) REQUIRE GitHub App permissions; manual webhooks can trigger previews but not comments.

## Setup — GitHub App

- Automated installation: set **Preview deployment access > Read and update pull requests** BEFORE **Register with GitHub** (requests read-write PR access + subscribes to PR events).
- Manual installation: **Pull requests = Read and write** under Repository permissions + subscribe to the **Pull request** event.
- Update an existing app: **Sources > [app] > Permissions > Update** → Pull requests Read and write → subscribe Pull request events → accept.

## Setup — repository webhook

1. **Webhooks**: random **Webhook secret** in the **GitHub** section → **Save changes** → copy the GitHub URL under **Manual Git webhooks**.
2. GitHub repo settings > **Webhooks > Add webhook**: Payload URL; SAME secret; SSL verification; **Let me select individual events** → **Pull requests**; **Active**.

## Docker Compose preview names

- A Compose preview runs in its own project/network: services keep their Compose names (`db`) and reach each other by them; each also answers to `<service>-pr-<id>` on the preview network, and `SERVICE_NAME_*` is the Compose service name.
- On a SHARED network (predefined network, or a network with `name:`/`external: true`), previews rename services to `<service>-pr-<id>` — a bare service name resolves to the PRODUCTION container. Use `${SERVICE_NAME_<SERVICE>}` as the hostname (`db` in production, `db-pr-<id>` in the preview); a preview using another service's bare name logs a warning.

## API

- `GET /applications/{uuid}/previews[/pull_request_id]` list/inspect; `POST /applications/{uuid}/previews` opens or redeploys. `deploy` permission redeploys an existing preview only; opening a new preview, changing `pull_request_html_url`/`git_type`/`docker_tag`, or choosing a `commit` also needs `write` (else `403`). Bitbucket requires a `commit` SHA; PR IDs are positive integers ≤ `2147483647`. `POST /deploy` with `pull_request_id` deploys an existing preview (the pull-request ref for deploy-key/public apps); Docker Image apps can open a preview or change its tag via `docker_tag` (needs `write`).

## Manage a preview

- In **Preview Deployments**, use **Links** (preview domain or Git request), **Logs** (deployment and runtime logs), and **Actions**.
- The **Actions** menu shows **Deploy** / **Deploy (without cache)** for a stopped preview, **Redeploy** / **Redeploy (without cache)** for a running preview, **Stop**, and **Delete**.
- A skipped GitHub pull request preview (skip marker, fork PR while public PR deployments are off, or no changed file in the watch paths) shows a deployment with status **Skipped** and the reason in the preview's deployment history.
- Manual preview: **Preview ID** must be a positive whole number and **Docker tag** must be a valid image tag.

## Verify

1. Open/update a PR → separate preview deployment appears → 2. test the changed behavior on the preview domain → 3. close the PR → preview removed.
