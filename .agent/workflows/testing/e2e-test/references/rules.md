# E2E Testing Rules

## Core Rules

Apply these when writing new tests and when reviewing existing ones.

### Self-contained tests (critical)

- Each test is self-contained; it never relies on other tests' state or artifacts.
- Start from fresh, dedicated data created in setup or the test body, with automatic cleanup.
- Test real user scenarios; simulate actual user behavior.

### User-facing locators (critical)

- Only user-facing locators: role, label, and text (e.g., `getByRole`, `getByLabel`, `getByText`).
- No CSS selectors, XPath, test IDs, or positional selectors (`nth()`, `first()`, `last()`).
- Exception: a test ID is acceptable for elements with no accessible role (error toasts, loading indicators) — prefer adding an accessible role first.

### Boundaries

- Visit and test only within the application's boundaries. Never drive or assert on external third-party systems; assert that navigation to them happened.

### Structure

- Title summarizes the flow: stakeholder, action, expectation.
- Max ~15 statements per test; encapsulate multi-step operations in semantic helpers — one per meaningful part of the user's journey, never low-level `click`/`fill` wrappers.

### Waiting and assertions

- No time-based waits (`sleep`, `waitForTimeout`) and no implementation-coupled waits (`waitForSelector`).
- Use the tool's auto-retriable assertions (e.g., Playwright's `expect(...).toBeVisible()`, `toHaveURL(...)`) so the test retries until the outcome appears.
- Prefer one strong assertion over many weak ones; use matchers that show full diffs on failure; never loop over locators with custom code.

### Navigation

- Assert navigation outcomes (destination renders, URL changed), never that a navigate function was called.
- Use shared route constants, not hardcoded path strings.
- Use the real routes/router — E2E is the safety net that catches route typos and contract drift that mocked tests miss.

### Data factories

- Build entities from factory functions with sensible defaults plus per-test overrides.
- Use meaningful domain data, not dummy strings.

## Critical Rules

1. Never mock internal collaborators in an E2E test; doubles are allowed only at external edges (third-party APIs) — and prefer asserting navigation instead of driving them.
2. Never use time-based waits; if the UI is slow, fix the test with auto-retriable assertions, not sleeps.
3. Never hardcode route strings; use the project's route constants.
4. Never leave test data behind: every factory-created entity is cleaned up.
5. Do not declare the gate complete with failing or skipped E2E tests unless they are recorded as known gaps in the report.

## Violation Reporting

When reviewing existing E2E tests, report violations as:

```text
Line X: Violates [rule] - [brief explanation]
```

Example: `Line 8: Violates user-facing locators - uses CSS selector '#email', should use getByLabel('Email')`

## Validation Checklist

Before declaring the gate complete, verify:

- [ ] Every approved journey has a passing test asserting its acceptance criteria
- [ ] Tests follow the Core Rules (spot-check locators, waits, assertions, cleanup)
- [ ] Suite run is green; flakes fixed or quarantined with a note
- [ ] E2E report saved (default `docs/testing/sprint_[number]_e2e_report.md`)
- [ ] `$code-security-audit` suggested for the sprint-close session

## Sources

Distilled from [agdev/claude-code `skills/testing-e2e/SKILL.md`](https://github.com/agdev/claude-code/blob/main/skills/testing-e2e/SKILL.md) (Playwright-centric rules, refactored here to be tool-agnostic) and Fowler's *Practical Test Pyramid*. Always adapt selectors and assertions to the project's detected E2E tool.
