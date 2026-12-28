# Expo Brownfield Integration

Distilled from `expo/skills` (`plugins/expo/skills/expo-brownfield/SKILL.md`).

## Inspect the Host First

- Identify the existing native app's entry point, navigation owner, native build system, deployment targets, and any linked React Native runtime; record installed Expo/RN/brownfield versions from the lockfile.
- Preserve the host's SwiftUI `App` / UIKit window and native screens when embedding features.
- **Never run `expo prebuild` in a manually maintained native host**, including during troubleshooting, not even for recovery: it regenerates the native directories and can delete hand-maintained native code. An isolated Expo producer may use CNG, keeping its generated `ios/` and `android/` separate from the consuming app. Before running prebuild in the producer (it overwrites `ios/` and `android/`), check that those directories have no hand edits and no uncommitted changes, and get the user's confirmation.

## Choose Isolated vs. Integrated

| Approach | Artifact shipped | When to choose |
| :--- | :--- | :--- |
| **Isolated** | Prebuilt AAR / XCFramework | Native team consumes RN as a library dependency without Node/RN tooling, or RN and native live in separate repos / release cadences |
| **Integrated** | RN + Expo sources in Gradle / CocoaPods | Single team owns both native and RN code and wants one unified build |

- Both approaches support Metro and Fast Refresh in Debug; choose integrated for shared build ownership, not for live JS iteration.

## Prerequisites and Version Alignment

- Build environment requires Node.js (LTS) and the project's existing package manager/lockfile (do not switch package managers). iOS builds need Xcode and CocoaPods; an isolated native consumer needs Xcode only.
- Keep an existing Expo/RN project on its selected SDK and align dependencies with `npx --yes @expo/agent-cli@latest install`. For a new producer, pick the current stable SDK compatible with the host's OS targets and toolchain.

## Host Verification

- Verify in the real native host (not only Expo Go or the producer's example app): open the RN screen with input, return a result to native, dismiss, reopen with fresh input, check listener cleanup and host navigation, and build the host in Release with a Release artifact and Metro stopped.

## Gradle Repositories and Credentials

- **JitPack**: do not add JitPack by default. The bare-minimum template lists it, but add it only when Gradle cannot resolve a specific dependency from `google()` or `mavenCentral()`, and limit it to that dependency's group with `content { includeGroup '<group>' }`.
- **Isolated publications**: for `remotePrivate` repos, set `username` and `password` in app config to `{ "variable": "ENV_VAR_NAME" }` so the plugin reads them from the environment at publish time. Never write a credential value into app config; if a variable is not set, ask the user to set it in their shell or CI secrets. `url` accepts a string or the same `{ "variable": ... }` form.
- **Host Gradle repositories**: read remote Maven credential values from environment variables or Gradle properties outside the repository, never from literals in the build file. Declare the repository in `dependencyResolutionManagement`, not the deprecated top-level `allprojects { repositories { ... } }` block.
