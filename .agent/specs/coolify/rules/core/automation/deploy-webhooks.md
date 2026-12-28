# Core › Automation › Deploy Webhooks

Source: coollabsio/coolify-docs `content/docs/core/automation/deploy-webhooks.mdx` @ main `7494fb3b`.

## Requirements

- API access enabled (self-hosted: **Settings > Advanced > API Access** if disabled).
- Permission to create an API token for the active team.
- The resource or tag to deploy; a secure secret store in the calling system.

## Deploy token

- **Keys & Tokens > API Tokens**: description, expiration, `deploy` permission — clear the `read` permission, which the form selects by default.
- A deploy-only token can trigger deploy webhooks without general read/write API access.
- Copy the token immediately — shown once. Store as e.g. `COOLIFY_TOKEN`; never commit it or place it in a workflow file.

## Webhook URLs

- Resource (one application/service): open the resource > **Webhooks** > copy **Deploy Webhook (auth required)** → `https://<host>/api/v1/deploy?uuid=<resource-uuid>&force=false`.
- Tag (every application/service with the tag): **Tags** > select tag > copy **Deploy Webhook URL** → `https://<host>/api/v1/deploy?tag=<tag-name>`.

## Trigger

- `POST` with `Authorization: Bearer $COOLIFY_TOKEN` — a `GET` request does not deploy: Coolify answers `405` with `This endpoint has changed to a POST request.`
- Requires exactly one of `uuid` or `tag` — never both in one request.

## Request options

| Option | Purpose | Example |
| --- | --- | --- |
| `uuid` | Deploy one or more resource UUIDs, comma-separated. | `uuid=abc,def` |
| `tag` | Deploy one or more tag groups, comma-separated. | `tag=api,worker` |
| `force` | Rebuild without using the build cache. | `force=true` |
| `pr` or `pull_request_id` | Deploy the preview of one pull request. Cannot be used with `tag`. | `pr=42` |
| `docker_tag` | Set the image tag of a Docker Image preview. Requires `pr` or `pull_request_id`. Cannot be used with `tag`. | `docker_tag=pr-42` |
| `cancel_previous` | Cancel older webhook, API, and MCP deployments of the same application, pull request, and server: `none` (default), `queued`, or `building`. | `cancel_previous=queued` |

- `cancel_previous=queued` cancels older deployments waiting in the queue; `building` also stops older deployments that are still building. A deployment that already started to replace containers always finishes; manual, restart, and rollback deployments are never cancelled.
- A request for a service pulls the images of its Compose file before it starts the stack, like **Deploy** on the service page. The start endpoint of the API does the same. With a mutable tag such as `latest`, the pull can update the service. See [Choose a lifecycle action](/services/operations/overview#choose-a-lifecycle-action).
- Docker Image apps: `pr` + `docker_tag` can open a new preview or change its image tag — needs `write` in addition to `deploy`; a `deploy`-only token can only redeploy an existing preview with its current tag. Other build packs: the preview must already exist.
- JSON `POST`: send the same option names in the request body.

## Verify

- An application request returns deployment details, including a deployment UUID when one was queued; confirm on the application's **Deployments** page.
- For services or tags, verify each affected resource from its own page — an accepted API request is not proof every resource became healthy.

## Troubleshoot

- 401 Unauthorized → token complete after `Bearer`, not expired, belongs to the team owning the target resource/tag.
- 403 Forbidden → token needs `deploy` permission; read-only tokens cannot trigger the endpoint.
- 405 on GET → the endpoint changed to POST; resend as `POST` (query string or JSON body).
- "uuid or tag is required" → include exactly one of `uuid`/`tag` in query string or JSON body.
- No resources found → UUID/tag name correct and in the token's team; for tags, at least one resource still has the tag.
- 429 Too Many Requests → wait for `Retry-After`; a busy deployment queue can also return 429 while a group deployment is being created.
