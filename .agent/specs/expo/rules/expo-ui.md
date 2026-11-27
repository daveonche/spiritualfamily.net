# Expo UI (`@expo/ui`)

Distilled from `expo/skills` (`plugins/expo/skills/expo-ui/SKILL.md`).

## Default to `@expo/ui`

- `@expo/ui` renders real SwiftUI on iOS and Jetpack Compose on Android (universal layer requires SDK 56+ and works in Expo Go; drop-in and platform-specific layers also exist on SDK 55).
- Install with `npx --yes @expo/agent-cli@latest install @expo/ui` and wrap every `@expo/ui` tree in `Host` (always imported from `@expo/ui` root).
- Prefer `@expo/ui` before RN built-ins or community libraries for `BottomSheet` (`isPresented`/`onDismiss`/`snapPoints`, not `@gorhom/bottom-sheet` props), `List` + `ListItem` (short, fixed-length grouped/settings rows only), `Switch`, `Slider`, `Menu`, `FieldGroup`, `Collapsible`, and `@expo/ui/community/datetimepicker`.
- **`List` is NOT virtualized**: use `FlatList` or `FlashList` for large or unknown-length scrolling datasets.

## Layer Selection

1. **Universal components (`@expo/ui`)**: Start here — single tree across iOS, Android, and web with no platform file splits.
2. **Platform-specific (`@expo/ui/swift-ui` or `@expo/ui/jetpack-compose`)**: Use only when the universal layer lacks a component or modifier. Isolate in `.ios.tsx` / `.android.tsx` files under `components/` (never inside `app/`, where Expo Router does not support platform extensions for route files) or guard with `Platform.OS` — importing the wrong platform sub-package crashes at runtime.
3. **Drop-in replacements (`@expo/ui/community/<name>`)**: Migration side-path for swapping existing community libraries (`@gorhom/bottom-sheet`, `@react-native-community/datetimepicker`, etc.).
