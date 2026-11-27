# Expo iOS App Clip Target

Distilled from `expo/skills` (`plugins/expo/skills/expo-app-clip/SKILL.md`).

## Target Setup and Associated Domains

- Set `expo.ios.bundleIdentifier` (`com.<org>.<app>`) and `expo.ios.appleTeamId` in `app.json`; the Clip bundle ID derives as `<parent>.clip`.
- Scaffold the target with `bun create target clip` (installs `@bacons/apple-targets` and writes `targets/clip/`).
- Wire Associated Domains in both places: `applinks:<domain>` and `appclips:<domain>` in `app.json` (`expo.ios.associatedDomains`), and `"com.apple.developer.associated-domains": ["appclips:<domain>"]` in `targets/clip/expo-target.config.js`.
- Host `public/.well-known/apple-app-site-association` (no extension) over HTTPS with both `applinks` and `appclips` (`["<TeamID>.<ClipBundleID>"]`), and deploy before testing association.
- Add the Smart App Banner `<meta name="apple-itunes-app" ...>` tag (with `app-clip-bundle-id` and `app-clip-display=card` for the Clip card) in `src/app/+html.tsx`.

## Permissions, Size Target, and Metadata

- Inspect parent permissions with `npx --yes @expo/agent-cli@latest config --type introspect` and mirror needed `ios.infoPlist` keys in `targets/clip/Info.plist`.
- Set `deploymentTarget: "17.6"` in the Clip target config for the higher iOS 17.6 App Clip size limit.
- Configure `apple.appClip` metadata (up to 3 invocation URLs and an 1800x1200 opaque PNG header image) in `store.config.json` via `eas-cli metadata:pull` / `metadata:push`.
- For JS-side App Clip detection and `SKOverlay` install prompts, expose a local Expo module (`create-expo-module --local`).
