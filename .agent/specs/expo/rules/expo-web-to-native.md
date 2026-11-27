# Expo Web to Native Migration

Distilled from `expo/skills` (`plugins/expo/skills/expo-web-to-native/SKILL.md`).

## Strangler-Fig Principles

- **Migrate, don't rewrite**: keep the app shippable at every step.
- **Ship on day one**: run the web UI inside a DOM-component shell (`expo-dom`) before nativizing any screen, then strangle high-value screens to native one by one (each DOM screen carries a ~2 MB web runtime).
- **Redesign, don't reskin**: nativized screens should feel OS-native — reach for `@expo/ui` first, then `expo-router` platform navigation (`NativeTabs`, large titles) and mobile UX (sheets, swipe, haptics), falling back to RN primitives only for custom layouts.

## Migration Sequence

1. **Assess**: Produce `migration-progress.md` separating page routes (screens) from server routes/ORM/auth (keep deployed or move to EAS Hosting). Bucket each screen (`port-as-is`, `nativize-now`, `nativize-later`, `hybrid`). Flag async Server Components (must split into client fetch + presentational component) and browser-only SDKs (in-app digital goods require store IAP, not Stripe).
2. **Scaffold**: Create the Expo shell and mirror web routes in Expo Router (`[id]/page.tsx` → `[id].tsx`).
3. **DOM shell**: Bring screens over as `'use dom'` components (`expo-dom`) and verify running behavior.
4. **Strangle to native**: Walk `migration-progress.md` top-down, one screen per pass (`@expo/ui` and DOM components both run in Expo Go on SDK 56+).
5. **Wire data/auth/storage**: Replace relative fetches, cookie sessions, `localStorage`, and web env vars per `expo-data-fetching`.
6. **Verify by running, not compiling**: A green `expo export` only proves bundling. Compare content and behavior of the running native app against the running web original.
