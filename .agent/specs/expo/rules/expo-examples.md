# Expo Official Examples (`expo/examples`)

Distilled from `expo/skills` (`plugins/expo/skills/expo-examples/SKILL.md`).

## Two Modes

- **Inspiration / adapt** (existing app): Mine `expo/examples` (`with-<library>` managed projects) for the canonical dependency set, `app.json` config plugins, and minimal wiring, then apply by hand — never scaffold on top of an existing project.
- **Scaffold** (greenfield): `npx --yes @expo/agent-cli@latest new my-app --example with-<library>`.

## Workflow Rules

- Confirm the live example name and check `meta.json` (`aliases` and `deprecated`) before recommending an example; default branch is `master` (not `main`).
- Read high-signal files first: `README.md` → `package.json` → `app.json` → integration code → `.env`. For multi-file examples, pull into a throwaway `/tmp/expo-ref/` directory (`degit` or sparse checkout) and delete when done.
- **Adapt non-destructively**:
  - Do not copy pinned versions from the example's `package.json`; install missing packages with `npx --yes @expo/agent-cli@latest install <pkg>` to align with the project's SDK.
  - Merge only the new `app.json` / `app.config.*` plugins and permissions into the existing config.
  - Recreate required env vars from the example's `.env` placeholders.
