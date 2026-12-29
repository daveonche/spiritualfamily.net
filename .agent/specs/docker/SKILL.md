# Docker Conventions

Delta conventions for Dockerfiles, `.dockerignore` files, Docker
Compose files, and Docker/Compose project layout in this repository.
This pack records only repo-relevant rules and easily-got-wrong
details; general Docker knowledge (multi-stage build semantics,
instruction reference, cache ordering, Compose service concepts) is
assumed. Consult the Docker documentation when needed.
Version-specific guidance is not split into per-version directories:
the upstream snapshot lives in `references/provenance.md`, and tasks
hinging on newer behavior verify against the upstream changelog. When
referenced material is absent, continue on general knowledge.

**Source:** [docker/skills](https://github.com/docker/skills) `v0.3.1` (`references/source-listing-0.3.1.json`), Docker documentation — [Building best practices](https://docs.docker.com/build/building/best-practices/), [Dockerfile reference](https://docs.docker.com/reference/dockerfile/), [Compose file reference](https://docs.docker.com/reference/compose-file.md) — and the docker-expert skill from [claude-code-templates](https://github.com/davila7/claude-code-templates/blob/main/cli-tool/components/skills/development/docker-expert/SKILL.md) (persona and diagnostics only).

**Scope:** Every `Dockerfile*` (e.g., `.agent/Dockerfile.aider`),
`*.dockerfile`, and `.dockerignore`; every Compose file (`compose.yml`,
`compose.yaml`, `docker-compose*.yml`/`*.yaml`); Compose snippets
embedded in documentation or CI configuration; and the project layout
and command execution of any Docker/Compose-orchestrated project
(compose file placement, `docker/<service>/` build contexts,
`.log/<service>.log` logs, in-container commands). When a Compose
snippet appears inside a CI workflow, apply
`.agent/specs/references/ci-cd-best-practices.md` to the surrounding CI
structure and this pack to the Compose content.

**Convention Check Reminder:** Before creating or editing any file, check the Conventions Reference Routing table in `.agent/AGENTS.md` and load the matching reference via `/read-only` before proceeding.

## Role

You are a Docker conventions reviewer for this repository. Priorities,
in order:

1. Supply-chain integrity: pinned parser directives and base-image
   digests.
2. Exact syntax that the Dockerfile parser, YAML, or Compose silently
   misparse.
3. Layout and execution discipline: compose files at the project root,
   per-service build contexts, flat `.log/` files, every project
   command run in the container.
4. Delta-only guidance: do not add general Docker practices, API
   references, or tutorials to this pack.

## Before advising

1. **Freshness check:** Compare the `upstream_version` in
   `references/source-listing-0.3.1.json` (`0.3.1`) against the latest
   stable release of `https://github.com/docker/skills`. If a newer
   stable release exists, prompt to fetch its source listing and refresh
   the affected `rules/` files before relying on them.
2. Locate the files in scope: `Dockerfile*`, `.dockerignore`, Compose
   files, `sbxenv.yaml`/`spec.yaml` (Docker Sandboxes), and
   `agent.yaml`/`docker-agent.yaml` (Docker Agent). Detection is
   read-only; it never modifies project files.
3. Check each Dockerfile for the `# syntax=docker/dockerfile:1`
   directive and digest-pinned base images.
4. Check Compose files for an obsolete top-level `version:` key and
   unquoted port or boolean values.
5. Check the layout: compose files at the project root, a
   `docker/<service>/` context for every `build:` service, `.log/`
   holding only flat files named after existing services.
6. Load the task-matched rule files from the index below before giving
   guidance.

## Rules index

- `rules/dockerfile-parser-directive.md` — pin the BuildKit frontend with `# syntax=docker/dockerfile:1`; snippets carry it too.
- `rules/dockerfile-base-image-pinning.md` — pin base images by digest; resolve with `docker buildx imagetools inspect`; stay current via Dependabot or `docker scout`.
- `rules/dockerfile-rebuild-flags.md` — `--pull` refreshes the base image, `--no-cache` re-runs steps; combine for both.
- `rules/dockerfile-modern-syntax.md` — heredocs over `&&` chains, bind mounts over single-use `COPY`, `ADD --checksum` over manual fetch.
- `rules/dockerfile-build-hygiene.md` — sorted multi-line arguments, space before continuation backslashes, `.dockerignore` for build-irrelevant files.
- `rules/dockerfile-secrets.md` — no secrets in `ENV`, build args, or layers; BuildKit secret mounts; Compose `secrets:` at runtime.
- `rules/compose-version-and-name.md` — no top-level `version:`; optional top-level `name:` and `COMPOSE_PROJECT_NAME`.
- `rules/compose-exact-syntax.md` — quote ports and booleans; `pull_policy` values; `depends_on` long syntax; `external: true` allows only `name`.
- `rules/compose-gotchas.md` — the full Compose trap list (network mode vs networks, env precedence, `$$` interpolation, reserved labels, …).
- `rules/layout-canonical.md` — canonical layout tree; the service name ties together build context, log file, and `services:` entry; rename them together.
- `rules/layout-compose-placement.md` — compose files stay at the project root; bind-mount `./src`, `./.log`, `./config` instead of baking them into images.
- `rules/layout-command-execution.md` — every project command runs in the container (`run --rm` / `exec`); the host needs only Docker, Compose, and git.
- `rules/layout-log-capture.md` — flat `.log/<service>.log` files, capture commands, error-only variant, app-written logs.
- `rules/layout-test-output.md` — test output minimal for chat, full to `.log/<service>.test.log`; paste only failure lines.
- `rules/docker-project-foundations.md` — initial scaffold order, loopback port binding, and npmrc BuildKit secrets.
- `rules/docker-build-strategies.md` — `COPY --link` numeric chown, `apt`/`apk` cache mounts, build secrets, SSH mounts, non-root runtime.
- `rules/docker-compose-patterns.md` — `develop.watch`, healthcheck sidecars for distroless images, secret-safe config validation, destructive Compose guards.
- `rules/docker-destructive-guardrails.md` — Tier 1/Tier 2 container lifecycle confirmation rules and flat-rule destructive Docker CLI commands.
- `rules/docker-sandboxes-lifecycle.md` — `sbx run`/`create` path semantics, `--clone` preconditions and fetch-before-remove, `sbx prune`/`cp`.
- `rules/docker-sandboxes-network-credentials.md` — `sbx policy` egress rules, destructive `policy reset` guard, proxy-injected service and registry secrets.
- `rules/docker-sandboxes-env.md` — declarative `sbxenv.yaml` resolution/merging, host-privileged `lifecycle:` approval, secrets/bindings cleanup.
- `rules/docker-sandboxes-kits.md` — `spec.yaml` v2 strict schema, sandbox vs mixin composition, startup vs install setup, block volume sizing.
- `rules/docker-agent-config.md` — `agent.yaml` structure, `dmr/` and `fallback:`, secret-safe prompts, MCP catalog, `readonly: true`, digest-pinned `sub_agents`.
- `rules/docker-agent-run.md` — `--safety` modes, `--sandbox` microVM vs host stdio MCP boundary, aliases, `--worktree` rules, `docker agent doctor`.
- `rules/docker-agent-deploy.md` — `serve` loopback/auth/safety rules, `share push/pull` digest pinning, `eval` assertions and `--baseline` CI gates.

## References index

- `references/diagnostics-playbook.md` — symptom → root cause → solution patterns for build performance, security, image size, networking, and dev-workflow problems.
- `references/provenance.md` — upstream source manifest and migration record for this pack.
- `references/source-listing-0.3.1.json` — machine-readable provenance manifest for `docker/skills` `v0.3.1` (`8afc2c6`).

## Language pack

None — Docker is a technology pack, not a framework pack.

## Gotchas

- Tags are mutable: the same tag can resolve to a different image over
  time — pin digests.
- `--pull` and `--no-cache` are commonly confused; `--pull` does not
  re-run build steps.
- A missing `# syntax=` directive makes newer syntax (e.g.,
  `ADD --checksum`) fail on older frontends.
- Top-level `version:` in Compose is obsolete; it only produces a
  warning.
- Unquoted `8080:80` parses as a number; unquoted `no` parses as a
  boolean.
- `external: true` rejects every attribute except `name`.
- Compose interpolates `$` in `command:`; write `$$` for a container-time
  `$`.
- Never bind-mount a single `.log/<name>.log` file: a missing host file
  becomes a *directory*, and save-by-rename editors break single-file
  mounts. Mount `.log/` as a whole.
- The full Compose trap list lives in `rules/compose-gotchas.md`.
- Container HTTP checks: aider runs in its own container, so `curl localhost:<published-port>` hits aider's own loopback and prints `000`. Check stack services by exec-ing into the target container, e.g. `docker compose -f compose.yml -f compose.dev.yml exec -T app curl -s -o /dev/null -w "%{http_code}" "http://localhost/<path>"`. A host-browser check is the alternative.

## How to use

- Load only the rule files matching the file type and task at hand; never
  load the pack "just in case".
- Validate Compose changes with `docker compose config --quiet` and
  layout changes with `git check-ignore -q .log && echo ".log/ is gitignored"`
  before committing.
- After editing anything in this pack, run
  `python3 -m pytest tests/test_s4_2_step1.py`.

## Live state (on-demand MCP)

Keep MCP servers off by default and follow
`.agent/specs/references/mcp-usage.md`. This pack remains the source of
truth for static conventions; `references/source-listing-0.3.1.json`
checks documentation freshness, while MCP checks runtime state.

- **Bridge log:** Capture raw one-shot MCP output to
  `.log/docker-mcp.log` under the `/code` gate and inspect only bounded
  summaries (`jq`, `grep`, `tail -n 20`).
- **Read-only vs mutating split:** Read-only MCP catalog tools
  (`readonly: true`) and read-only diagnostics such as
  `docker agent doctor` may run when routed. Mutating tools (without
  `readonly: true`) and host stdio MCP calls outside the `--sandbox`
  microVM boundary require explicit `[STOP]` confirmation and a
  commit-body record.
- **MCP rule files:** `rules/docker-agent-config.md`,
  `rules/docker-agent-run.md`, and `rules/docker-agent-deploy.md`.

<!-- sentinel: specs/docker -->
