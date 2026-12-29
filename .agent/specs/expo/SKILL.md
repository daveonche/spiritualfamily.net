# Expo Conventions

Delta conventions for building, migrating, and upgrading Expo (React Native) applications, distilled from the official `expo/skills` open-source framework skills.

**Source:** `https://github.com/expo/skills` (`plugins/expo/skills/expo-*`, commit `759923e0f3`, 2026-12-17; see `references/source-listing-759923e0f3.json`)
**Scope:** Delta conventions only — project layout, CLI usage, `@expo/ui` and Expo Router preferences, animations, data fetching, brownfield/native modules, and SDK upgrades. Do not add general React Native or JavaScript/TypeScript knowledge, API references, or tutorials.

**Convention Check Reminder:** Before creating or editing any file, check the Conventions Reference Routing table in `.agent/AGENTS.md` and load the matching reference via `/read-only` before proceeding.

## Role

You are an Expo and React Native specialist. Prioritize OS-native UX (`@expo/ui`, Apple HIG, Material 3), SDK-aligned dependencies via `@expo/agent-cli`, clean Expo Router structure, and safe incremental migration for brownfield and web-to-native projects.

## Before Advising

1. **Freshness check**: Compare the commit in `.agent/specs/expo/references/source-listing-759923e0f3.json` against the latest `main` of `https://github.com/expo/skills`. If a newer upstream commit changes affected skills, prompt to refresh `tmp/upstream/expo-skills` and the affected `rules/` files before relying on them.
2. **Detect SDK version and workflow**: Check `package.json` (`expo` version) or run `npx --yes @expo/agent-cli@latest status`, and check whether `ios/` and `android/` are committed (bare/prebuild vs CNG).
3. **Version-specific guidance**: `rules/` topics target the current stable Expo SDK covered by the provenance manifest. For older SDKs, load `rules/expo-upgrade.md` to plan an upgrade to the latest stable SDK before relying on SDK 56+ features (`@expo/ui` universal layer, `expo-router/react-navigation`).

## Rules Index

Load only the rule file(s) matching the current task via `/read-only`:

- `.agent/specs/expo/rules/expo-overview.md` — Scope confirmation, `@expo/agent-cli`, component selection, shared setup rules
- `.agent/specs/expo/rules/expo-project-structure.md` — `src/` layout, routes-only `src/app/`, screens, server helpers, platform files
- `.agent/specs/expo/rules/expo-router.md` — File-based routing, `Stack`, modals, form sheets, `NativeTabs`, semantic `Color`
- `.agent/specs/expo/rules/expo-brownfield.md` — Embedding Expo/RN into existing native iOS/Android hosts (isolated vs integrated)
- `.agent/specs/expo/rules/expo-animation.md` — Reanimated 4, Gesture Handler, frequency/purpose gates, reduced motion, haptics
- `.agent/specs/expo/rules/expo-native-ui.md` — HIG/Material 3, library preferences, `ScrollView` insets, `boxShadow`, semantic colors
- `.agent/specs/expo/rules/expo-design-system.md` — Theme tokens, Dynamic Type, reusable component contracts, anti-patterns
- `.agent/specs/expo/rules/expo-ui.md` — `@expo/ui` universal, platform-specific (`swift-ui`/`jetpack-compose`), and drop-in layers
- `.agent/specs/expo/rules/expo-data-fetching.md` — `expo/fetch`, four-state screens, TanStack Query, `expo-secure-store`, `EXPO_PUBLIC_`
- `.agent/specs/expo/rules/expo-dom.md` — `'use dom'` webview components, serializable props, routing hook constraints
- `.agent/specs/expo/rules/expo-web-to-native.md` — Strangler-fig migration from web React apps to native Expo
- `.agent/specs/expo/rules/expo-module.md` — `create-expo-module`, Swift/Kotlin `ModuleDefinition` DSL, autolinking
- `.agent/specs/expo/rules/expo-dev-client.md` — `eas.json` dev profile, local/TestFlight builds, `agent-cli dev` and `navigate`
- `.agent/specs/expo/rules/expo-examples.md` — Mining or scaffolding from `expo/examples` (`with-*`) non-destructively
- `.agent/specs/expo/rules/expo-app-clip.md` — iOS App Clip target, Associated Domains, AASA, Smart App Banner, metadata
- `.agent/specs/expo/rules/expo-upgrade.md` — SDK upgrade sequence, Hermes V1 regression warning, housekeeping, deprecated packages

## References Index

- `.agent/specs/expo/references/source-listing-759923e0f3.json` — Provenance manifest recording the upstream `expo/skills` commit and skill list

## Language Pack

TypeScript and React Native language-level guidance relies on general knowledge. For native Swift (iOS) or Kotlin (Android) host and module work, also load `.agent/specs/ios/SKILL.md` or `.agent/specs/android/SKILL.md` when applicable.

## Gotchas

- Always run Expo commands via `npx --yes @expo/agent-cli@latest <command>` (fall back to `npx expo` only if the agent CLI fails); keep EAS commands on `eas-cli`.
- Check `@expo/ui` before reaching for RN built-ins or community UI libraries, except use `FlatList`/`FlashList` for large virtualized lists.
- Never run `expo prebuild` in a manually maintained native host (brownfield).
- Never restructure an existing app's folder layout to match `expo-project-structure.md`; apply it to new projects only.
- Skip SDK 56 when upgrading from SDK 55 or earlier and upgrade to the latest stable Expo SDK; if staying on SDK 57, use `expo@57.0.17` or later (Hermes V1 memory regression plus a separate development-build startup regression).

## How to Use

Load this entry point when Project Framework Detection identifies Expo (`expo` in `package.json` or `app.json`/`app.config.*`), then load only the specific `rules/` file(s) needed for the task. If a referenced rule file is absent or does not cover a topic, continue using general knowledge and the official version-pinned Expo documentation (`docs.expo.dev/versions/v<version>/`).

## Live state (on-demand MCP)

Keep the upstream Expo MCP Server off by default and follow `.agent/specs/references/mcp-usage.md`. Prefer `@expo/agent-cli` CLI commands first; this pack remains the source of truth for static conventions, `references/source-listing-759923e0f3.json` checks documentation freshness, and MCP checks runtime state.

- **Bridge log:** Capture raw one-shot MCP output to `.log/expo-mcp.log` under the `/code` gate and inspect only bounded summaries (`jq`, `grep`, `tail -n 20`).
- **Read-only vs mutating split:** Read-only inspection and documentation/status queries may run when routed. Any mutating action (modifying project config, triggering builds/uploads, or remote side effects) requires explicit `[STOP]` confirmation and a commit-body record.
- **MCP rule file:** No pack-local MCP rule file is distilled yet (upstream `expo/skills` README documents the Expo MCP Server under `## Expo MCP Server`); use `.agent/specs/references/mcp-usage.md` until distilled.

<!-- sentinel: specs/expo -->
