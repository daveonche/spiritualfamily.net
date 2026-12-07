# Integration Testing Rules

## Core Rules

Apply these when writing new tests and when reviewing existing ones.

### Structure (critical)

- Title pattern: `When {scenario}, then {expectation}`.
- Three phases — Arrange, Act, Assert — with line breaks between; assertions only in the Assert phase.
- Max ~10 statements and max 3 assertions per test; totally flat: no try-catch, no loops, no console output.
- Smoking gun: every data point in an assertion must appear in the Arrange phase (assert `activeOrder.id`, never a magic `'123'`).
- Self-contained: each test creates its own state and never relies on other tests.

### Mocking boundaries (critical — the integration essence)

- Mock ONLY external collaborators (payment, email, third-party APIs). Never mock internal systems — routing, state management, internal modules, the ORM, the database.
- Prefer network interception over function mocks for HTTP (e.g., `responses`/`respx` for pytest, MSW/Nock for JS runners).
- Mocks use the real types/interfaces of the mocked code, so contract changes fail fast; define and reset them in the test file or setup, never in external files.
- If a seam cannot be tested without mocking an internal collaborator, do not silently mock it — flag it in the report as a design smell.

### Database testing

- Test side effects: add multiple records, assert only the intended ones changed.
- Assert via the public API/entrypoint, never direct DB queries.
- Pre-seed only reference metadata (countries, currencies); create test-specific records in each test; each test acts only on its own records.
- Use type matchers for auto-generated fields; add randomness to unique fields; test cascading deletes/updates.

### Contracts

- Fixtures must mirror the ACTUAL API response structure — copy real responses, never invent fantasy shapes; document provenance (endpoint, date captured, backend version).
- Destructure responses in tests exactly as consumers will — this catches property-name mismatches.
- Include edge-case fixtures: empty arrays, null values, missing optional fields.
- Add runtime validation for HTTP responses where the stack supports it; types alone cannot validate runtime payloads.

### Error handling

- Map HTTP status to the correct error type: 404 → NotFound, 401 → Unauthorized, 403 → Forbidden, 5xx → ServiceUnavailable. One test per error scenario.
- Assert error type and message context (resource name, IDs); never a generic "throws anything" assertion.
- Test error propagation through the layers the story touches (client → service → handler).

### Data factories

- Build entities from factory functions with sensible defaults plus per-test overrides; type the params like the code under test.
- Use meaningful domain data; faker for universal fields; randomize multi-option fields; arrays default to 2 items.
- Never rely on factory defaults for boolean flags under test — set both states explicitly.

### Test discipline

- Extra mile: testing a filter? Also assert items that should NOT appear. Testing save? Use two items.
- Deliberate fire: choose options more likely to fail (least-privileged role, boundary values).
- Bug fixes: amend the existing test that SHOULD have caught the bug, and verify it fails before applying the fix — don't just add a new test.

## Critical Rules

1. Never mock internal collaborators; doubles are allowed only at external edges (third-party APIs).
2. Never use time-based waits; drive async behavior through the test runner's facilities.
3. Assert via the public entrypoint — never direct DB queries or internal state inspection.
4. Fixtures must mirror real API responses; never invent structure from scratch.
5. Do not declare the gate complete with failing or skipped tests unless they are recorded as known gaps in the report.

## Violation Reporting

When reviewing existing integration tests, report violations as:

```text
Line X: Violates [rule] - [brief explanation]
```

Example: `Line 12: Violates mocking boundaries - mocks the internal ORM layer; only external collaborators may be doubled`

## Validation Checklist

Before declaring the gate complete, verify:

- [ ] Every approved seam has at least one test exercising it with real collaborators
- [ ] The story's acceptance criteria are asserted across the composed steps
- [ ] Error scenarios per external edge use the correct status-to-error mapping
- [ ] Tests follow the Core Rules (spot-check mocking boundaries, AAA, assertions, cleanup)
- [ ] Suite run is green; flakes fixed or quarantined with a note
- [ ] Integration report saved (default `docs/testing/S<X.Y>_integration_report.md`)
- [ ] Handoff suggested (next story's analysis, or sprint-close gates)

## Sources

Distilled from [agdev/claude-code `skills/testing-unit-integration/SKILL.md`](https://github.com/agdev/claude-code/blob/main/skills/testing-unit-integration/SKILL.md) (unit + integration rules; the integration-relevant rules are refactored here — unit-test rules remain in `$testing-unit-test`) and Fowler's *Practical Test Pyramid*. Always adapt mocks, factories, and assertions to the project's detected test runner.
