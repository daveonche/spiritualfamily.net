# Mobile App Design & Implementation Templates

Resolve every bracketed placeholder from context before outputting any template.

## Context Verification

```text
I have found in the context (per quote scan):
✓/✗ Framework detection procedure in .agent/workflows/documentation/framework-docs/references/framework-detection.md
✓/✗ Tech stack document in [filename]
✓/✗ Architecture design document in [filename]
✓/✗ Mobile framework spec in [filename]
✓/✗ Loaded references in [filenames]
```

## Mobile Design Direction

```text
Mobile Design Direction:

1. Purpose: [what the app does for its users; core flows]
2. Platform Design Language: [Material 3 / Human Interface Guidelines emphasis per platform; shared design system vs platform-native feel]
3. Navigation Architecture: [pattern per platform — bottom tabs, stack, drawer; deep links]
4. Offline & Sync Strategy: [offline-first cache, queue-and-retry, conflict resolution; what works without network]
5. State & Data Layer: [state management approach, API client design against the backend contract, local storage]
6. Device Integration: [push notifications, camera, location, biometrics — required vs deferred]
7. Performance & Accessibility Budgets: [launch time, memory, battery; screen reader labels, contrast, touch targets]
8. Branding Integration: [where the [BRAND_NAME] signature lives — About/Settings entry linking to [BRAND_URL]; app icon and splash treatment]
9. Framework Alignment: [how the direction conforms to the detected framework spec, the tech stack document, and each loaded reference]
10. Native Migration Strategy (if migrating from Kotlin/Swift to React Native/Expo): [brownfield isolated vs integrated vs greenfield rewrite; screen-by-screen cutover order; native Kotlin/Swift modules to bridge via local Expo modules; host parity criteria]
```

## Design Plan

```text
Design Plan:

1. File Inventory:
   - [entry points and project layout per the detected framework spec]
   - [screens and navigation per the approved direction]
   - [shared components/widgets, state, API client, local storage]
   - [platform-specific code and configuration — manifests, entitlements, build config]
   - [assets: app icons, splash screens, adaptive icons]
   - [any generated *.md documentation, which must follow .agent/specs/references/github-flavored-markdown.md]
2. Screen Map: [screen-by-screen layout regions and states (loading/empty/error/offline), behavior per device class]
3. Design Tokens: [theme variables for palette, type scale, spacing, elevation per platform]
4. Offline Plan: [what is cached, what queues, how sync conflicts resolve, offline UI states]
5. Branding Element: [the About/Settings signature: placement, platform-idiomatic styling, uses the confirmed [BRAND_NAME] and [BRAND_URL]]
6. Store Listing Inputs: [app title, short description, category, screenshot plan — design inputs for `$deployment-release`, not store submissions]
7. Framework Conformance: [how each file follows the detected framework spec and each loaded reference]
8. Native Migration & Bridging Plan (if migrating from Kotlin/Swift to React Native/Expo): [Kotlin/Swift screens mapped to Expo Router routes and `@expo/ui` / native components, local Expo modules (`modules/`) wrapping preserved native code, and brownfield host integration points]
```
