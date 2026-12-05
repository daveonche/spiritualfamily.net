# Code Review Checklist

Load this reference during `[STEP 3]` of `$code-review` for structured review passes.

## Pass 1: Critical checks

Classify the scope first (`docs-only`, `CI/infra`, `scripts/tooling`, `application`, `mixed`), then check:

- **SQL and data safety**: parameterized queries, transaction boundaries, and safe defaults.
- **Concurrency and state**: race conditions, TOCTOU gaps, and missing locks or constraints.
- **Trust boundaries**: shell injection, path traversal, and untrusted input or LLM output reaching sinks.
- **Enum and contract completeness**: new enum values or status codes handled across all consumers outside the diff.
- **Gate integrity**: watch for weakened checks (removed or skipped tests, committed placeholders, tautological assertions, `--no-verify`, `continue-on-error`, relaxed thresholds, swallowed exceptions, or zero run green). Read deleted lines as closely as added ones. Always surface gate findings to the user.
- **Uncapped spend**: a paid call, retry, loop, or fan out with no bound on count or spend, or a cap checked in the wrong unit or after spend, is `[BLOCKING]` on sight.
- **Sideways sweep**: when you find a real bug, check sibling routes and call sites for the same bug class.

## Pass 2: Informational and domain checks

- **Scope drift and intent**: compare changes against the story steps or plan; flag missing requirements and undeclared behavior changes (defaults, exit codes, routes, side effects).
- **Testing quality**: check for missing negative path and edge case tests, renames that empty standing negative assertions, shared mutable state or flaky timing assertions, and regression tests without red proof.
- **Test suite hygiene**: when auditing the test directory, flag unneeded or brittle tests that assert prose wording or headings in human only narrative docs (such as `docs/` sprint plans, status reports, or upgrade notes), wording assertions on prompt files that go beyond machine checked contracts, and redundant step tests that duplicate existing coverage.
- **Maintainability**: dead code, unused imports, magic numbers, stale comments or messages whose guard changed, and missed side effects on one branch.
- **Shared code reuse**: informational only; require at least two verified first party callers and check existing helpers first.
- **Simplification (advisory only)**: flag only unrequested structure (`delete`, `stdlib`, `native`, `speculative`, `shrink` saving 5+ lines). Never flag behavioral tests, contract tests, error paths, edge cases, input validation, security guards, or accessibility for deletion (unneeded tests on human only narrative docs are handled under Test suite hygiene above).

## Conditional specialist checks

Apply only when the scope touches these areas:

- **API contract**: breaking schema or field changes, new required params, status code or auth drift, inconsistent error shapes, pagination or rate limit changes, and OpenAPI or docs drift.
- **Data migration**: reversibility, data loss risk (dropped columns, narrowing types, `NOT NULL` without backfill), lock duration (missing `CONCURRENTLY`), batched backfills, and multi phase deploy safety.
- **Performance**: N+1 queries, missing indexes on new `WHERE` or `ORDER BY` columns, quadratic loops, unbounded list queries, blocking I/O in async handlers, and frontend fetch waterfalls or heavy bundle imports.
- **Frontend design**: calibrate against `DESIGN.md` or `design-system.md` when present; tag `[HIGH]`, `[MEDIUM]`, or `[LOW]`; check `outline: none` without replacement, `!important`, body text under 16px, skipped headings, and missing focus states. Skip vendor, reset, generated, and test fixture CSS.
- **State machines**: when adding or changing a proposal, hold, approval, or invitation state machine, check every `kind x action` cell for a test asserting the resulting row (not just status or a mocked store) and flag collapsed destructive branches as `[BLOCKING]`.
- **Red team pass**: on large diffs or when security finds `[BLOCKING]` issues, probe load and concurrency, partial completion or silent failures, frontend only trust assumptions, empty or double submit edge cases, and cross category gaps at integration boundaries.

<!-- sentinel: code/review/checklist -->
