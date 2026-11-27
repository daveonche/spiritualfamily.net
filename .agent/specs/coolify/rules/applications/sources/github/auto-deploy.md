# Applications › Sources › GitHub › Auto Deploy

Source: coollabsio/coolify-docs `content/docs/applications/sources/github/auto-deploy.mdx` @ main `4445fa9a`.

## Three paths

- **GitHub App**: Coolify sets **Auto deploy** to **Deploy on push (webhooks)** by default. If set to **Manual deployments only**: application > **Advanced > Deployment > Auto deploy** → **Deploy on push (webhooks)**; push a commit to the configured branch and confirm a deployment appears.
- **GitHub Actions**: when a workflow should run tests, build and publish an image, then request the Coolify deployment.
- **Repository webhook**: for a public repository or a deploy-key-connected private repository.

## Repository webhook setup

1. Application > **Advanced > Deployment > Auto deploy** → **Deploy on push (webhooks)**.
2. **Webhooks** page: enter a random **Webhook secret** in the **GitHub** section → **Save changes** → copy the GitHub URL under **Manual Git webhooks**.
3. GitHub repo settings > **Webhooks > Add webhook**: paste the Coolify URL into **Payload URL**; enter the SAME secret; keep **Enable SSL verification**; select **Just the push event**; keep **Active**.
4. Push a commit; confirm GitHub records a successful delivery and Coolify starts a deployment.

## Watch paths and older pushes

- **Watch Paths** (General > Build): one pattern per line — commas do NOT separate patterns (`apps/api/**,packages/shared/**` is one pattern matching neither); patterns support `*`, `**`, `?`, `!`, last match wins; test with a documentation-only commit first.
- Newer pushes cancel older QUEUED webhook deployments by default (only the latest commit builds); **Advanced > Deployment** controls this and can also stop in-flight builds — see the advanced rule.

## Secret handling

- The webhook secret authenticates deliveries — store it like a password and use the same value in Coolify and GitHub.
