# Expo Native Modules and Views

Distilled from `expo/skills` (`plugins/expo/skills/expo-module/SKILL.md`).

## Scaffolding and Platform Support

- Prefer `create-expo-module` over creating native module files manually; use `create-expo-module add-platform-support` to add platforms later instead of copying native directories.
- Choose **local module** (lives in `modules/` or `expo.autolinking.nativeModulesDir`, uses host app tooling, no `index.ts` barrel unless `--barrel` is passed) for one app, or **standalone module** for reuse/monorepos/publishing.
- Pass an explicit slug/path, `--platform`, and opt-in `--features` (`Constant`, `Function`, `AsyncFunction`, `Event`, `View`, `ViewEvent` which implies `View`, `SharedObject`). `--name` changes the native class name, not the folder name.

## DSL and Autolinking Shape

- Swift (iOS) and Kotlin (Android) share the same `ModuleDefinition` DSL (`Name`, `Function`, `AsyncFunction`, `Property`, `Constant`, `Events`, `View`, `Prop`, `EventDispatcher`, `SharedObject`).
- Load in TypeScript via `requireNativeModule("MyModule")` from `"expo"`.
- In `expo-module.config.json`, `apple.modules` uses the bare Swift class name (`"MyModule"`), whereas `android.modules` uses the fully-qualified Kotlin class name (`"expo.modules.mymodule.MyModule"`).
- Note: migrating an existing Swift module from the 1.0 definition DSL to the 2.0 macro API (`@ExpoModule`, `@JS`, `@Event`) is handled separately by the experimental `expo-migrate-module` skill.
