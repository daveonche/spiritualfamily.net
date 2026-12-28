# Expo Project Structure

Distilled from `expo/skills` (`plugins/expo/skills/expo-project-structure/SKILL.md`).

## New Projects Only

- Apply this layout only to **new** Expo Router projects with no committed folder structure yet.
- Never restructure an existing app to match; follow the existing app's conventions and ask before moving files.

## Canonical Layout

```text
├── assets/
├── public/                       # static web files stay at the repo root
├── scripts/
├── src/
│   ├── app/                # Expo Router routes ONLY — every file is a route
│   │   ├── api/            # server API routes (+api.ts)
│   │   ├── _layout.tsx
│   │   ├── _layout.web.tsx # platform-specific layout
│   │   └── index.tsx
│   ├── components/         # reusable UI (kebab-case; complex → folder + index.tsx)
│   ├── screens/            # screen bodies rendered by src/app/ route files
│   ├── server/             # server-only helpers used by app/api
│   ├── utils/              # standalone helpers + colocated *.test.ts
│   ├── hooks/              # reusable hooks (use-theme.ts, ...)
│   ├── constants.ts
│   └── theme.ts
├── app.json
├── eas.json
└── package.json
```

## Directory Rules

- **`src/` and `src/app/`**: Keep app code under `src/` (default template aliases `@/*` to `./src/*`). If both `app/` and `src/app/` exist, only `src/app/` is used and the root `app/` is ignored. `src/app/` is routes-only; never put components, types, or utilities there.
- **`components/`**: Generic, reused UI with one named export per file in **kebab-case** (`bar-chart.tsx`). Promote complex components to a folder with `index.tsx` and colocated private sub-components so the import path (`@/components/table`) stays unchanged.
- **`screens/`**: Move complex screen bodies out of `app/` into `screens/`; keep route files thin (URL params and rendering the screen). Colocate screen-private components inside the screen folder, either beside `index.tsx` as `screens/home/card.tsx` or nested as `screens/home/components/card.tsx`.
- **`server/` and `app/api/`**: Group `+api.ts` server routes under `app/api/` and shared server-only helpers in `src/server/` to separate secret env vars (`process.env.X`) from frontend code (`EXPO_PUBLIC_*`).
- **Platform-specific code**: Use `Platform.select` / `Platform.OS` for small differences; split larger variants into `.ios`, `.android`, `.native`, `.web` files with identical props and a required default file (imported extension-free).
- **Colocate styles and tests**: Keep `StyleSheet.create({ ... })` at the bottom of the component file (not in `.styles` files) and place `foo.test.ts` beside `foo.ts`.
- **Root config**: Keep `app.json` / `app.config.ts`, `eas.json`, `package.json`, `assets/`, `public/`, `scripts/`, and agent instructions (`AGENTS.md`) outside `src/`. The `public/` folder stays at the repo root even when routes live in `src/app/`.
