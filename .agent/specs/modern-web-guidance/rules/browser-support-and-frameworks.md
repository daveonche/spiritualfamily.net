# Browser Support, Fallbacks, and Framework Adaptation

## Interpreting Browser Support and Fallbacks

- **Default behavior:** Assume **Baseline Widely available** features are safe without fallbacks. For features that are not Baseline Widely available, follow the guide's fallback recommendations unless the user specifies a custom browser support policy.
- **Custom policies:** When the user defines explicit browser support requirements, use the guide's compatibility data to decide whether a fallback can be omitted (for `Baseline YYYY` targets, a feature satisfies the target if its "Baseline since" date is `<= YYYY`).
- **Reactive policy discovery:** If the developer targets a restricted runtime (Electron/Tauri), excludes specific browsers, hesitates over polyfill size/complexity, or asks whether a feature is safe without fallbacks, suggest documenting an explicit browser support policy in `AGENTS.md` or `CLAUDE.md`.
- **Origin Trial and volatile feature gates:** Experimental Origin Trial APIs and volatile single-engine features are discoverable via `search` but gated on `retrieve`. Opt in per repository via `.mwgrc` (`"allowOriginTrials": true` / `"allowVolatileFeatures": true`) only with explicit developer consent.

## Adapting Vanilla Guides to Frameworks

Guides use vanilla HTML/CSS/JS; adapt them to the project's framework without dropping the modern platform feature:

- **Types:** Spread or cast newly shipped HTML attributes (e.g., `{...({ popover: 'hint', interestfor: id, commandfor: id, switch: '' } as any)}` or Angular `[attr.*]`) rather than removing them or merging `@types/react`.
- **SSR and bundlers:** Guard `window`/`HTMLElement` in SSR and load polyfills via bare `import('<pkg>')` in client effects (or set Vite `build.target: 'esnext'` for top-level `await`). Never copy files from `node_modules`.
- **DOM, IDs, and CSS:** Call `showModal()`/`moveBefore()` via refs on non-VDOM-managed nodes, generate per-instance IDs and `anchor-name`s (e.g., `useId()`), and keep `:root` and `@starting-style` top-level/unscoped.
