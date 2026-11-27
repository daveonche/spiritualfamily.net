# Expo Design Systems

Distilled from `expo/skills` (`plugins/expo/skills/expo-design-system/SKILL.md`).

## Adopt Before You Build

- Detect any existing styling library (NativeWind/Tailwind, Tamagui, Restyle, Unistyles) or token file (`theme.ts`, `src/theme/`, `constants/theme.ts`, `constants/Colors.ts`) first and extend it in its own idiom.
- Never introduce a second competing token system beside an existing one.

## Theme Tokens

- Centralize tokens under one entry point (`src/theme/` or `src/theme.ts`): `colors`, `spacing` (4-point grid: `xs: 4`, `sm: 8`, `md: 16`, `lg: 24`, `xl: 32`, `xxl: 48`), `typography` (named ramp via `ThemedText`), `radius` (paired with `borderCurve: "continuous"`), `shadows` (`boxShadow` strings), and `motion` (`fast: 150`, `base: 250`, `slow: 400`).
- Keep semantic/platform colors (`Color` from `expo-router`) static-safe in token files; keep brand light/dark pairs hook-only (`useBrandColors()`) and apply them at render time.
- Never disable Dynamic Type (`allowFontScaling={false}`); use padding/`minHeight` so rows grow cleanly.
- Never hardcode repeated hex colors, font sizes, or spacing multiples outside the theme.

## Reusable Components and Review

- Define an explicit contract for shared primitives in `src/components/`: `variants`, `sizes` (mapped to tokens), `states` (default, pressed via `Pressable`, disabled, loading), `style` override merged last, and accessibility role/label/state.
- Prefer composition (`children`) over proliferating content props; promote to `src/components/` only when used in 2+ screens with a nameable role and a smaller API than implementation. Do not wrap native controls (`Switch`, `DateTimePicker`, stack headers, `@expo/ui` views).
- Watch for named anti-patterns ("native slop"): custom web modals instead of native sheets, wrapping every row in a card instead of grouped lists, emoji icons instead of SF Symbols/Material icons, decorative hero gradients pushing tasks below the fold, and full-screen spinner blinks.
