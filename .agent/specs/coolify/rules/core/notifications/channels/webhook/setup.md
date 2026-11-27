# Core › Notifications › Channels › Webhook › Setup

Source: coollabsio/coolify-docs `content/docs/core/notifications/channels/webhook/setup.mdx` @ main `4445fa9a`.

## Scope

- Webhook notifications send a JSON `POST` request to an endpoint you control — use this channel to connect Coolify to an automation workflow, incident system, or custom application.

## Before you start

- Prepare an endpoint that: accepts `POST` requests over HTTP or HTTPS; accepts a JSON request body; is reachable from the Coolify instance; records requests or provides another way to verify delivery; returns a successful HTTP response promptly after accepting a request; can safely receive the same event more than once if a delivery is retried.
- For an initial test, use a development endpoint or request inspector where you can view the method, headers, and JSON body — move to the production endpoint only after the test succeeds.

## Configure the webhook

- **Notifications > Webhook**: enter the endpoint in **Webhook URL** > **Save changes**.
- Select **Enable** — Coolify requires a valid webhook URL before it enables the channel.
- Under **Notification events**, select the events to send to the endpoint — see the notification-events rule for each trigger.
- Select **Send test** and inspect the request received by your endpoint. Confirm all of the following: the request method is `POST`; the body is valid JSON; the body contains `"event": "test"`; your endpoint returns a successful response without waiting on long-running work.
- A received test confirms that Coolify can reach the current URL and submit a request — it does not verify that every event-specific field is handled by your application.

## Endpoint requirements

- Coolify accepts URLs with the `http` or `https` scheme; the URL must contain a valid host without a trailing dot.
- For server-side request protection, Coolify resolves the host and checks every address when you save the URL and again before each delivery; it connects only to the checked address and does not follow redirects — use the final URL of the endpoint.
- Accepted: public addresses. Refused unless the host/address is in **Allowed internal targets** (instance administrator, **Settings > Advanced > Outbound endpoints**): private-network addresses (`10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`, `fc00::/7`), hostnames ending in `.local`/`.internal`/`.cluster.local`, other reserved/special-use addresses (`0.0.0.0`, `100.64.0.0/10`). Loopback (`localhost`, `127.0.0.0/8`, `::1`): additionally needs **Localhost targets** = **Allowed**. Always refused: link-local (`169.254.0.0/16`, `fe80::/10`, cloud metadata).
- A refusal error says the URL points to a local or private address that is not allowed and links to the setting. The same rules apply to the Discord and Slack webhook URLs.

## Delivery behavior

- Coolify queues webhook deliveries and sends the JSON request body with Laravel's HTTP client — a delivery job allows up to five total attempts, with a 10-second backoff between attempts.
- Response handling: `2xx` → delivered; `429`/`5xx` → retried; `401`/`403`/`404`/`410` → counted as a failed delivery, no retry — after 3 failed deliveries in a row Coolify disables the channel; any other status (including redirects) → warning logged, no retry. If the URL fails the endpoint checks at delivery time, no request is sent and a warning is logged.
- Your endpoint should respond promptly and handle duplicate event payloads safely.
- WARNING: Coolify does not add a signature or shared-secret header — use an unguessable HTTPS URL or an authenticated gateway when the endpoint is exposed to the internet.
- Event identifiers and fields: see the upstream webhook payload reference (`/core/notifications/channels/webhook/payload-reference`).

## Troubleshoot webhook delivery

If the test does not reach your endpoint:
1. Confirm that the URL starts with `http://` or `https://` and includes the complete path expected by the receiver.
2. Confirm that the URL is not refused by the endpoint requirements — for a private or internal endpoint, ask an instance administrator to add it to **Allowed internal targets**.
3. From the Coolify server's network, confirm that DNS resolves the hostname and that firewalls allow the connection.
4. Check the receiving service's access and application logs — a request can reach a reverse proxy but fail before the application records it.
5. Confirm that the endpoint accepts `POST` with a JSON body and responds promptly.
6. If a private IP is used, confirm that the Coolify instance has a route to that private network.
7. If the endpoint answers with a redirect, enter the final URL — Coolify does not follow redirects.
8. If the channel turned off by itself, fix the URL and select **Enable** again (see the notification-events rule on disabled channels).

- If the test succeeds but a production event does not arrive, confirm that the event is enabled under **Notification events** and compare the receiver's parser with the payload for that event (upstream: `/core/notifications/channels/webhook/payload-reference`).
