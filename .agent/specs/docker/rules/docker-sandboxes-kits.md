# Docker Sandboxes: Kits (spec.yaml)

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-sandboxes-kits`, standalone `sbx kit`, experimental schemaVersion `"2"`).

## Kit kinds and strict schema

- Every kit requires `schemaVersion: "2"`, `kind:` (`sandbox` or `mixin`), and `name:` (`^[a-z0-9]([a-z0-9-]{0,62}[a-z0-9])?$`). Decoding is strict: any unknown field is a hard error.
- Exactly one `kind: sandbox` composes into a sandbox; any number of `kind: mixin` kits layer onto it. Mixins must not declare `sandbox:`, `extends:`, or `mixins:`.
- `sandbox:` is required on `kind: sandbox` unless `extends:` inherits from a built-in agent (e.g., `extends: shell`). `sandbox.build:` is accepted but not built by this runtime — `image:` is still required.
- `extends:` resolves built-in agent names only (remote git/OCI parents fail). `mixins:` in `spec.yaml` is accepted with a warning and not applied — compose via `--kit` or `sbx kit add`.
- Do not redefine a base agent's credential service in a mixin (`shell`, `docker-agent`, `opencode` already own `github`); use additive routing-only `apiKey.inject` with `required: false` instead. OAuth belongs on sandbox kits only.

## Egress, setup, volumes, and args

- `permissions.network.allow` is additive across composed kits and global/per-sandbox policy; removing a host from a kit's `allow` list does not prove it is blocked — verify with `sbx policy check network --sandbox <name> <host>`.
- `setup.install[].command` is a shell string (`sh -c`, runs once as root; `chown agent:agent` any writes under `/home/agent`). `setup.startup[].command` is an exec-style list (`list<string>`, runs on every start as uid 1000, must be idempotent). `setup.files[]` writes at startup (supports `${WORKDIR}` only) and is distinct from the static `files/home/` and `files/workspace/` tree copied at create time.
- `volumes:` apply at creation time only (`sbx kit add` skips them). Always set `size:` on block volumes (unsized defaults to 50 GiB; 512 MiB is the practical floor).
- `args:` are referenced via `${{ kit.args.NAME }}` before decoding; quote placeholders in string fields (`"${{ kit.args.version }}"`) so numeric values do not fail decoding. Never pass secrets via `--kit-arg`.

## Validation and distribution

- `sbx kit validate` checks local dir, ZIP, or git (OCI rejected) for schema well-formedness only — it does not test composition or runtime egress.
- `sbx kit add SANDBOX REFERENCE` injects mixins only at runtime and cannot apply container-immutable settings (`security.privileged`, `volumes:`).
