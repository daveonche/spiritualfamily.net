# Integration Testing Gotchas

Load this file before starting `### [STEP 1]` of `.agent/workflows/testing/integration-test/SKILL.md`.

- `S<X.Y>` story IDs must come from the sprint stories file (chain Phase 2); do not guess them.
- Run this gate only after the story's Phase 4A/4B (or 7A/7B) iteration loop has completed ALL of the story's steps — integration asserts composed steps, not per-step progress.
- Do not run integration and unit tests in the same command; different targets, different speeds.
- Detect the test runner and HTTP interception library from the dependency definition file; write in that idiom — do not import vitest patterns into pytest or vice versa.
- A flaky integration test is a failed test: fix it or quarantine it with a note in the report; never ignore reds.
- Real database in tests: use a dedicated test database or containers; never point tests at a shared or production database.
- Bracketed items in templates (e.g., `[filename]`, `[chosen filename]`) are placeholders — resolve them from context, never output them literally.
