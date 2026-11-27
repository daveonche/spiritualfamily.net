# Expo Router Navigation

Distilled from `expo/skills` (`plugins/expo/skills/expo-router/SKILL.md`).

## Code Style and Routes

- Use **kebab-case** for route and component filenames (e.g., `comment-card.tsx`); never use special characters.
- Always remove old route files when moving or restructuring navigation.
- Prefer `tsconfig.json` path aliases over relative imports.
- Keep routes in `app/` (or `src/app/`) only; never co-locate components, types, or utilities in the routes directory.
- Always maintain a route matching `/` (it may live inside a group route).

## Library and API Preferences

- Use `Color` from `expo-router` for native semantic colors rather than raw `PlatformColor`.
- On SDK 56+, import navigation primitives from `expo-router/react-navigation` instead of `@react-navigation/*` directly.
- Prefer `Stack.SearchBar` for screen search bars.
- Use `headerLargeTitleEnabled` on SDK 56+ (replaces deprecated `headerLargeTitle`).

## Navigation Primitives

- **Links**: Use `<Link href="/path" />` from `expo-router` (`asChild` for custom pressables). Add `<Link.Preview />` and `<Link.Menu>` context menus where appropriate on iOS.
- **Stacks**: Define stacks in `_layout.tsx` using `Stack` from `expo-router/stack`, and set page titles with `<Stack.Title>`.
- **Modals**: Present modals via `<Stack.Screen name="modal" options={{ presentation: "modal" }} />` rather than custom modal components.
- **Form sheets**: Use `presentation: "formSheet"` with `sheetGrabberVisible: true`, `sheetAllowedDetents`, and `contentStyle: { backgroundColor: "transparent" }` (liquid glass on iOS 26+).
- **Native tabs**: Use `NativeTabs` from `expo-router/unstable-native-tabs` wrapped in `ThemeProvider` (`DarkTheme` / `DefaultTheme`), with shared group routes (e.g., `(index,search)/`) so tabs can push common detail screens.
