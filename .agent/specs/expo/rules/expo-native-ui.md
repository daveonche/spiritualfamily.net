# Expo Native UI Guidelines

Distilled from `expo/skills` (`plugins/expo/skills/expo-native-ui/SKILL.md`).

## Running and Building

- **Try Expo Go first** (`npx --yes @expo/agent-cli@latest status`, then `start`). Create custom dev builds only for local Expo modules (`modules/`), Apple targets, third-party native modules not in Expo Go, or custom native config beyond `app.json`.

## Library Preferences

- Check `@expo/ui` (`expo-ui`) first for sheets, pickers, sliders, toggles, menus, and grouped-form sections; use `FlatList` / `FlashList` for large virtualized lists.
- Never use removed RN modules (`Picker`, `WebView`, `SafeAreaView`, `AsyncStorage`) or legacy `expo-permissions`.
- Use `expo-audio` / `expo-video` (not `expo-av`), `expo-symbols` `SymbolView` on iOS + Material icons on Android (not `@expo/vector-icons`), `react-native-safe-area-context`, `process.env.EXPO_OS` (not `Platform.OS`), `React.use`, `expo-image`, `expo-glass-effect`, and `Color` from `expo-router` (not raw `PlatformColor`).
- On SDK 56+, import from `expo-router/react-navigation` rather than `@react-navigation/*` directly.

## Layout, Styling, and Behavior

- Follow Apple HIG on iOS and Material Design 3 on Android; never dress one platform in the other's chrome.
- Use `<ScrollView contentInsetAdjustmentBehavior="automatic" />` (and on `FlatList`/`SectionList`) instead of `<SafeAreaView>`; never wrap a root `FlatList`/`FlashList` in an outer `ScrollView`.
- Prefer `useWindowDimensions` over `Dimensions.get()`, flex `gap` over margins, `contentContainerStyle` padding on `ScrollView`, `{ borderCurve: 'continuous' }` on non-capsule corners, and CSS `boxShadow` (never legacy RN shadow/elevation props).
- Centralize semantic colors in `theme/colors.ts` using `Platform.select` with `Color.ios.*`, `Color.android.dynamic.*`, and web hex fallbacks. Call `useColorScheme()` in components rendering them on Android; never pass opaque `Color` values into Reanimated styles.
- Every data screen handles four states (loading, error, empty, content); forms use `keyboardShouldPersistTaps="handled"` and never let the keyboard cover the primary action; add `selectable` on copyable `<Text />` and `fontVariant: 'tabular-nums'` on counters.
