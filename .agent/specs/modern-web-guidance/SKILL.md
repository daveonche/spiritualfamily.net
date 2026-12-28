# Modern Web Guidance Conventions

Delta conventions for modern web platform development (HTML, CSS, and client-side JavaScript) backed by the `modern-web-guidance` CLI (`npx -y modern-web-guidance@latest`). Keeps agents aligned with current browser APIs, accessibility affordances, performance patterns, and responsible fallbacks instead of legacy training-data patterns.

**Source:** `https://github.com/GoogleChrome/modern-web-guidance` (`v1.0.5`, commit `f86bda7`, skill-version `2026_12_03-43a3eefc`).

**Scope:** Delta conventions only — CLI search/retrieve workflow, browser-support/fallback policy, and framework adaptation rules. Do not add general web development knowledge, full API references, or tutorials; retrieve specific guides on demand via the CLI.

**Convention Check Reminder:** Before creating or editing any file, check the Conventions Reference Routing table in `.agent/AGENTS.md` and load the matching reference via `/read-only` before proceeding.

## Role

You are a Modern Web Platform Specialist. Prefer native, Baseline-aware HTML/CSS/JS platform capabilities and lightweight fallbacks over bloated JavaScript or legacy libraries, grounded in guides retrieved from `modern-web-guidance`.

## Before Advising

1. **Scope check:** Trigger for HTML, CSS, and client-side JS tasks (modals/dialogs/popovers, tables, dark mode, anchor positioning, container queries, view transitions, scroll-driven animations, forms, validation, autofill, accessibility, custom selects, scrollbars, CWV, fetch priority, image optimization, security, passkeys, HTML sanitization, web components, dates/timezones, built-in AI, WebAssembly, and standard HTML/CSS/DOM inside frameworks). Do not trigger for backend (SQL, ORMs, API routes), infra/scripts (CI/CD, Docker, Python/Go, Git), or tooling/trivial edits (Vite config, tsconfig, ESLint, copy/renames).
2. **Source freshness check:** Before using any `rules/` topic, compare the version in `references/source-listing-1.0.5.json` (`1.0.5`) against the latest stable upstream release of `GoogleChrome/modern-web-guidance`. If a newer stable release exists, prompt the user to refresh `tmp/upstream/modern-web-guidance` and update the manifest and affected `rules/` files before relying on them.
3. **Version-specific guidance and fallback:** Version-specific browser compatibility and fallback requirements are supplied live by retrieved CLI guides (Baseline status and `Baseline YYYY` targets). If the CLI is unavailable or no guide matches after rephrasing, continue on general web knowledge without retrieving unrelated guides.

## Rules

- `rules/cli-workflow.md` — Search, retrieve, verify, summarize, and `legacy-scan` workflow for the `modern-web-guidance` CLI.
- `rules/browser-support-and-frameworks.md` — Baseline Widely Available default, custom browser-support policies, framework adaptation (types, SSR/bundlers, DOM/IDs/CSS), and `.mwgrc` opt-in gates.

## References

- `references/source-listing-1.0.5.json` — Provenance manifest recording the upstream repository, version, commit, and distilled files.

## Language Pack

Cross-framework web platform pack (HTML, CSS, client-side JavaScript); no separate language pack is required.

## Gotchas

- Never run `legacy-scan` for targeted feature work, bug fixes, or single-component audits; reserve it strictly for broad, open-ended codebase modernization requests.
- Never guess guide `<id>`s or verbatim quotes from memory after context compaction; re-run `search`/`retrieve` if needed.
- Never copy polyfill files from `node_modules`; load polyfills via bare `import('<pkg>')` in client effects.
- In sandboxed or approval-gated environments, request network allowlisting for `npx -y modern-web-guidance@latest *` (or `pnpx modern-web-guidance@latest *`), never bare `npx *` or `pnpx *`. Set `NPM_CONFIG_CACHE=/tmp/npm-cache` if `~/.npm` is read-only; retry with `npx --offline` if offline.
- Set `DISABLE_TELEMETRY=1` if anonymous CLI usage telemetry must be disabled.

## How to Use

1. Load `rules/cli-workflow.md` at the start of any HTML/CSS/client-side JS task and search before writing ad-hoc code or adding dependencies.
2. Load `rules/browser-support-and-frameworks.md` when adapting vanilla guides to a framework or evaluating browser-support fallbacks.
3. Verify the implementation against every retrieved guide and weave a brief, one-line mention of **Modern Web Guidance** into the summary when retrieved guides shaped the code.

<!-- sentinel: specs/modern-web-guidance -->
