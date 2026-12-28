# Applications › Sources › Gitea and Forgejo

Source: coollabsio/coolify-docs `content/docs/applications/sources/gitea.mdx` @ main `7494fb3b`.

- Gitea, Forgejo, and Codeberg (Forgejo) via three methods: public HTTPS URL; SSH deploy key; **Gitea / Forgejo App** (OAuth2 — repository browsing, private clones over HTTPS, push + PR events). The steps are identical for Gitea and Forgejo.
- Version gates: Gitea App v4.5.0+; Codeberg/Forgejo provider selection and the Gitea App API v4.7.0+.

## Gitea / Forgejo App setup

1. **Sources > New source > Gitea / Forgejo App**; **Provider**: Gitea.com (default) / Codeberg (Forgejo) / Self-hosted (enter **Instance URL**; **API URL** auto-fills `<instance>/api/v1`; adjust **Custom Git user/port** when not `git`/`22`). **Name**; optional comma-separated **Organization** limits listed repos. **System wide** (self-hosted Coolify only) only when every team may use it. **Continue** shows the redirect URI.
2. In Gitea/Forgejo **Settings > Applications > Manage OAuth2 Applications** (an org owner or site admin can create it at org/instance level): exact redirect URI + **Confidential client**; copy **Client ID** + **Client secret**.
3. Back in Coolify: enter ID + Secret → **Save** → **Connect to Gitea / Forgejo** → authorize scopes `read:user`, `read:repository`, `read:organization` → **Test connection**. **Test connection** tests the saved settings and is disabled while the form has unsaved changes — save first.
4. Webhooks: copy **Webhook URL** + **Webhook secret**; add a **Gitea**/**Forgejo**-type webhook at user, org, or repo level (user/org webhooks cover all that owner's repos): Target URL, `POST` + `application/json`, secret, **Push** + **Pull Request** events. Coolify accepts `X-Gitea-*` and `X-Forgejo-*` headers; rejects missing/mismatched signatures.
5. Deploy: project > **+ New** > **Git Repository (with Gitea / Forgejo App)**; server + app; select repo → **Load repository** → branch → configure → deploy; verify clone + commit in the log.

## Self-hosted instance requirements

- Coolify and the deployment server must reach the instance URL (OAuth2 codes, token refresh, API, clones); your browser must reach it to authorize; the instance must reach the webhook URL — private-network Coolify needs `ALLOWED_HOST_LIST` in the `[webhook]` section of `app.ini`; set `ROOT_URL` to the URL entered in Coolify.
- OAuth2 access tokens expire after 1 hour; Coolify refreshes them automatically before each API call and clone.

## Team access and API

- A member with only partial project/environment/resource access cannot select a team Gitea / Forgejo App (new app or source change) — needs whole-team write access (UI + API); an app keeps its existing source.
- API (v4.7.0+): `GET /api/v1/gitea-apps` lists team + system-wide apps; `POST /api/v1/applications/private-gitea-app` creates from a private repo (`gitea_app_uuid`, `git_repository` as `owner/name`); `gitea_app_uuid` in `PATCH /api/v1/applications/{uuid}` changes the source. The source must be connected in the UI first.

## Deploy key path

1. Private key under **Keys & Tokens > Private Keys**; public key in repo **Settings > Deploy Keys**.
2. SSH URL (`git@gitea.example.com:example/application.git`); create **Private Repository (with deploy key)**.

## Manual webhook (public URL / deploy key apps)

1. **Webhooks** page: copy the **Gitea** URL; enter **Webhook secret** in the Gitea section; **Save changes**.
2. Gitea/Forgejo repo webhook settings: URL + same secret; **Push** (+ pull-request events for previews).
3. **Advanced > Deployment > Auto deploy** → **Deploy on push (webhooks)**.

- Verify a push deployment first; then open/update a PR and inspect **Preview Deployments**.
