# E2E Testing Gotchas

Load this file before starting `### [STEP 1]` of `.agent/workflows/testing/e2e-test/SKILL.md`.

- `S<X.Y>` story IDs must come from the sprint stories file (chain Phase 2); do not guess them.
- Run this gate only after the Phase 4A/4B (or 7A/7B) iteration loop has completed for all sprint stories — E2E asserts composed behavior, not per-step progress.
- Do not run E2E and unit tests in the same command; different targets, different speeds.
- Detect the E2E tool from the dependency definition file and config; when the project declares none, fall back to the orchestrator's baked-in @playwright/test (exact-pinned in Layer D5 of `.agent/Dockerfile.aider` — the source of truth for its version; never describe it as "latest"). Write in the active tool's idiom — do not import Playwright patterns into Cypress or vice versa.
- A flaky E2E test is a failed test: fix it or quarantine it with a note in the report before sprint close; never ignore reds.
- Keep the suite small: if a journey can be verified with fewer tests, write fewer tests.
- Bracketed items in templates (e.g., `[filename]`, `[chosen filename]`) are placeholders — resolve them from context, never output them literally.
