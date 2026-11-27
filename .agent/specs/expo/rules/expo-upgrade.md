# Expo SDK Upgrades

Distilled from `expo/skills` (`plugins/expo/skills/expo-upgrade/SKILL.md`).

## Upgrade Sequence

- **Hermes V1 regression warning**: If upgrading from SDK 55 or earlier, skip SDK 56 and upgrade directly to SDK 57 (`expo@57.0.9` or later) to avoid the Hermes V1 memory regression with `react-native-worklets` / `react-native-reanimated`. Do not guide users to opt in/out of Hermes V1 or use Worklets Bundle Mode as a production workaround.
- Run:
  1. `npx --yes @expo/agent-cli@latest install expo@latest` and `npx --yes @expo/agent-cli@latest install --fix`
  2. `npx --yes @expo/agent-cli@latest doctor`
  3. Clear caches (`export -p ios --clear`, remove `node_modules .expo`, `watchman watch-del-all`)
- Check whether `ios/` and `android/` exist: if neither exists (CNG), skip `prebuild --clean` and bare-workflow cache cleanup (`pod install --repo-update`, `./gradlew clean`).

## Housekeeping and Deprecated Packages

- Delete `sdkVersion` and redundant `"newArchEnabled": true` from `app.json`; enable `"experiments": { "reactCompiler": true }` on SDK 54+; ensure `react-native-worklets` is installed when using Reanimated on SDK 54+.
- Keep `expo-constants` as a direct dependency whenever `expo-router` is installed, and run `doctor` after removing any dependency.
- Review `expo.install.exclude` in `package.json`, outdated files in `patches/`, and redundant `babel.config.js` / `metro.config.js` / `autoprefixer` (unneeded on SDK 53+).
- Bump versioned `docs.expo.dev/versions/v<version>/` links in `AGENTS.md`.
- Migrate deprecated packages before removing them: `expo-av` → `expo-audio` + `expo-video`; `expo-permissions` → per-package APIs; `@expo/vector-icons` → `expo-symbols`; `AsyncStorage` → `expo-sqlite/localStorage/install`; `expo-app-loading` → `expo-splash-screen`; `expo-linear-gradient` → `experimental_backgroundImage`.
