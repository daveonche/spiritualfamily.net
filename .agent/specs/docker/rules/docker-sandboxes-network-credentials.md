# Docker Sandboxes: Network Policy & Credentials

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-sandboxes-network-credentials`, standalone `sbx` CLI).

## Network egress policy

- Initialize global policy once before the first sandbox: `sbx policy init <allow-all|balanced|deny-all>` (`balanced` is the recommended starting point).
- **Deny wins over allow** for the same hostname/CIDR; an allowed hostname is not checked against CIDR deny rules for its resolved IP.
- Rules are global by default; pass `--sandbox NAME` to scope a rule or `sbx policy rm network` to one sandbox. At creation time only, `--deny-network` narrows egress without widening org policy.
- Use `sbx policy check network [--sandbox NAME] TARGET` to test effective decisions and `sbx policy log [SANDBOX]` to inspect historical decisions.
- **`sbx policy reset` is destructive:** it deletes the entire local policy store and stops the daemon and every running sandbox. Never propose it as a routine troubleshooting step; use targeted `sbx policy rm network` instead.

## Service secrets

- `sbx secret set [SERVICE]` stores proxy-managed credentials (sandbox sees a sentinel; proxy injects the real value on matching domains). Storing a secret never grants network egress — verify with `sbx policy check network`.
- `oauth.passthrough: true` (without a refresh sentinel) forwards the real token to the sandbox; do not enable it merely to bypass auth failures.
- Dynamic secrets (`--ref op://...` or AWS ARN, or `--command '...'`) execute on the host with user privileges — never point `--command` at untrusted or agent-influenced input.
- Never pass secrets via `--env`, `--kit-arg`, or `--env-arg` (all are unmasked).

## Registry credentials

- `sbx secret set --registry HOST --password-stdin` is **host-pulls-only by default** (never injected into sandboxes).
- `--all-sandboxes` injects into every new sandbox's registry login; `--sandbox NAME` injects into that sandbox only.
- Use `--registry-auth-endpoint` when a registry's Bearer auth endpoint is on a different hostname.
- `sbx secret rm --registry HOST` without `--sandbox` removes both host-only and global (`--all-sandboxes`) entries; add `--all-sandboxes` to remove only the global entry, or `--sandbox NAME` to remove only that sandbox's entry.
