# Expo DOM Components

Distilled from `expo/skills` (`plugins/expo/skills/expo-dom/SKILL.md`).

## When to Use and Avoid

- **Use** for web-only libraries (charts, syntax highlighters, rich text editors, canvas/WebGL, iframes) or incrementally migrating existing React web components to native (renders in WKWebView on iOS, WebView on Android, as-is on web).
- **Avoid** for performance-critical native UI, simple layouts, deep native API integration (use local Expo modules), or `_layout` files (layout routes cannot be DOM components).

## Core Rules

- Place `'use dom';` at the top of its **own file** with a **single default export** (cannot be inline or combined with native components).
- Pass **serializable props only** (strings, numbers, booleans, arrays, plain objects), plus async functions to expose native actions to the webview.
- Type the `dom?: import("expo/dom").DOMProps` prop to configure `scrollEnabled`, `contentInsetAdjustmentBehavior`, and `style` (ignored on web).
- Import CSS inside the DOM component file (isolated webview JS context; cannot share state directly with native) and `require()` assets rather than relying on `public/`.
- `<Link />` and `useRouter()` work inside DOM components, but synchronous native routing hooks (`useLocalSearchParams`, `useGlobalSearchParams`, `usePathname`, `useSegments`, `useRootNavigation`, `useRootNavigationState`) must be read in the native parent and passed as props. Detect the environment with `IS_DOM` from `expo/dom`.
