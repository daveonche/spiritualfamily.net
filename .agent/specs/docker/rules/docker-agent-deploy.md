# Docker Agent: Serving, Sharing & Evaluating

Delta rules distilled from `docker/skills` `v0.3.1` (`skills/docker-agent-deploy`).

## Serving (`docker agent serve`)

- Default listeners are loopback-only (`mcp`: `127.0.0.1:8081`, `api`: `8080`, `a2a`: `8082`, `chat`: `8083`, `acp`: stdio only). Never bind beyond loopback without authentication (`--auth-token`, or `--api-key`/`--api-key-env` for `serve chat`); treat `--insecure-no-auth` as a rare, documented exception.
- `serve mcp` defaults to stdio; pass `--http` with `--auth-token` only when network reachability is required.
- Never set `--safety autonomous` on a network-reachable listener (`mcp --http`, `chat`, `a2a` default to `restricted`; `api` and `acp` expose no `--safety` flag).
- For multi-user `serve api`, pass `--session-workingdir-root` to confine session working directories.

## Sharing (`docker agent share`)

- `docker agent share push` automatically inlines `instruction_file` contents so the OCI artifact is self-contained.
- Pin `sub_agents` referencing a pushed artifact to a digest (`name@sha256:...`).
- Pass `--force` on `share pull` only when intending to overwrite an existing local config.

## Evaluating (`docker agent eval`)

- Record eval sessions from real runs via `/eval` in the TUI rather than hand-writing JSON; prefer deterministic `assertions` over LLM-judged `relevance` when an exact check is possible.
- `ANTHROPIC_API_KEY`/`OPENAI_API_KEY` are forwarded into eval containers automatically; `GITHUB_TOKEN`/`GH_TOKEN` are **not** — pass `-e GITHUB_TOKEN` explicitly when needed.
- Gate CI on regressions with `--baseline <file> --regression-tolerance <n>`; a previously passing eval that fails always gates, and zero-eval runs are rejected.
- Re-run evals with the deployment's exact `--safety` flag before restarting a served listener after config changes.
