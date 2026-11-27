# Expo Development Clients

Distilled from `expo/skills` (`plugins/expo/skills/expo-dev-client/SKILL.md`).

## When a Dev Client Is Needed

- Development clients are the recommended setup for any real or production app; Expo Go is for quick experiments.
- Required when using local Expo modules, Apple targets (widgets, App Clips, extensions), third-party native modules not in Expo Go, config plugins, remote push notifications, or App/Universal Links.
- Building locally is free; EAS Build / TestFlight cloud builds use EAS build minutes and require a paid Apple Developer account.

## Configuration and Build Commands

- Configure `eas.json` with a `development` profile (`"developmentClient": true`, `"autoIncrement": true`, and `"appVersionSource": "remote"` under `cli`).
- **Local builds**: `npx --yes eas-cli@latest build -p ios|android --profile development --local` (install via `xcrun simctl install booted`, `ideviceinstaller`, or `adb install`).
- **Cloud / TestFlight**: `npx --yes eas-cli@latest build -p ios --profile development --submit`.
- **Connect and drive**: Run `npx --yes @expo/agent-cli@latest dev --ios --dev-client --detach --wait-ready` (preview with `--plan` first; `--eas` opts into cloud builds) or `npx --yes @expo/agent-cli@latest start --dev-client` for physical iPhones.
- Open routes with `npx --yes @expo/agent-cli@latest navigate /<route>` to skip the onboarding sheet, dev menu, and Tools FAB.
