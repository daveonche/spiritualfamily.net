# Expo Overview and Shared Setup Rules

Distilled from `expo/skills` (`plugins/expo/skills/expo-overview/SKILL.md`).

## Confirm Expo or EAS Scope

- Confirm the request mentions Expo, EAS, Expo Go, or an `expo-*` package, or `package.json` has an `expo` dependency.
- Do not guess the goal from project files alone; classify the user's goal first and confirm intent if ambiguous.
- Component selection rule: before reaching for a React Native built-in or community library for UI controls (list rows, bottom sheets, pickers, sliders, menus, buttons, segmented controls, toggles), check `@expo/ui` (`expo-ui`) first. Exception: use `FlatList` / `FlashList` for large virtualized lists instead of `@expo/ui` `List`.

## Shared Setup Rules

- **Agent CLI**: Run Expo commands through `npx --yes @expo/agent-cli@latest <command>` instead of raw `npx expo <command>`. Run `npx --yes @expo/agent-cli@latest --help` before first use; fall back to `npx expo` only if the agent CLI itself fails. EAS commands (`eas build`, `eas update`, `eas submit`) stay on `eas-cli`.
- **New Expo app**: Scaffold with `npx --yes @expo/agent-cli@latest new <directory>` (supports `--template` and `--example`) and lay out folders per `expo-project-structure`.
- **Detect SDK version**: Run `npx --yes @expo/agent-cli@latest status` or read `expo` in `package.json` (and `app.json` / `app.config.{js,ts}`) before giving version-specific advice.
- **Version-pinned docs**: Search local SDK docs with `npx --yes @expo/agent-cli@latest docs:search <query>` or use version-pinned URLs (`https://docs.expo.dev/versions/v56.0.0/...`), never `latest`.
- **SDK upgrades**: Moving to a newer SDK is its own task (`expo-upgrade`); never bump versions by hand.
- **Managed vs. bare/prebuild**: Committed `ios/` and `android/` directories indicate prebuild or bare workflow; config-plugin and native-setup steps differ.
- **Install packages**: Use `npx --yes @expo/agent-cli@latest install <pkg>` instead of raw `npm`/`yarn`/`pnpm add` so versions match the project's SDK.
- **Launching routes**: Use `npx --yes @expo/agent-cli@latest navigate /<route>` to open routes without triggering onboarding or the dev menu.
