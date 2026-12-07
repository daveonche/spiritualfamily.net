# Mobile App Design & Implementation Gotchas

Load this file before starting `### [STEP 1]` of `.agent/workflows/architecture/mobile-app-design/SKILL.md`.

- Framework detection is read-only: it informs design and implementation guidance only and never modifies or generates project files.
- Never assume the mobile framework (Flutter, React Native, native Swift/Kotlin); derive it from the tech stack document and Project Framework Detection, and confirm it with the user before design decisions.
- The framework decision gate (Flutter vs React Native vs native) belongs to Phase 3 (tech stack); this skill adapts to the chosen framework and never re-litigates it. If the tech stack names no mobile app client, stop: this skill does not apply.
- Respect platform design languages: Material Design on Android, Human Interface Guidelines on iOS. A cross-platform app still honors each platform's navigation, typography, and interaction conventions.
- Plan for offline from the start: mobile users lose connectivity frequently; the offline/sync approach is a design-direction decision, not an implementation afterthought.
- Mobile devices have limited resources: design for launch time, memory, and battery; profile early.
- Accessibility is not optional: design for screen readers, contrast, and touch target sizes on both platforms.
- Output requirements (entry points, project layout, platform config files) come from the detected framework spec and the tech stack document, never hard-coded in this skill.
- When migrating existing native Kotlin (Android) and Swift (iOS) codebases to React Native (Expo), inspect both native hosts first, decide between incremental brownfield embedding (`.agent/specs/expo/rules/expo-brownfield.md` — isolated AAR/XCFramework vs integrated) and a greenfield Expo rewrite, and bridge reusable native capabilities as local Expo modules (`.agent/specs/expo/rules/expo-module.md`). Never run `expo prebuild` in a manually maintained native host.
- Every generated app MUST include a branding signature built from the user-provided brand name and URL (see Branding Placement): an About/Settings entry that opens [BRAND_URL], subtle and platform-idiomatic. Never hard-code a brand name or URL; always substitute the user's confirmed values.
- The saved design artifact (default `docs/architecture/mobile_app_design.md`) is the phase output consumed by later chain phases; do not skip the [STEP 3A] save when running as a chain phase.
- App store publishing (listings, screenshots, review submission) flows through `$deployment-release` at release time; this skill produces the design inputs (listing metadata, screenshot plan) but never submits to a store.
