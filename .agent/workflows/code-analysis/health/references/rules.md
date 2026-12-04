# Rules: Codebase Health Check

## Category weights

Weights sum to 100 (GBrain is not used in this repo).

| Category | Weight |
| :--- | :--- |
| Type check | 24.4 |
| Lint | 20.0 |
| Tests | 31.2 |
| Dead code | 14.4 |
| Shell lint | 10.0 |

## Scoring rubric

| Category | 10 | 7 | 4 | 0 |
| :--- | :--- | :--- | :--- | :--- |
| Type check | Clean (exit 0) | Under 10 errors | Under 50 errors | 50 or more errors |
| Lint | Clean (exit 0) | Under 5 warnings | Under 20 warnings | 20 or more warnings |
| Tests | All pass (exit 0) | Over 95% pass | Over 80% pass | 80% or less pass |
| Dead code | Clean (exit 0) | Under 5 unused | Under 20 unused | 20 or more unused |
| Shell lint | Clean (exit 0) | Under 5 issues | 5 or more issues | N/A (skip) |

- Parse counts from the complete captured log, not the displayed tail. A zero match count cannot make a non-zero exit clean.
- A skipped category has no score. Its weight is shared proportionally among the scored categories.
- A capture failure (log creation, redirection, parsing, or display) is `ERROR`, never `CLEAN` or `SKIPPED`. Report the composite as `N/A, capture failed`, do not redistribute its weight, and do not write a history row.
- Composite = sum of (score times weight) divided by the sum of the scored weights.
- If no category ran, report `N/A, no checks ran` with no numeric composite and no history row.

## History format

Only when a numeric composite exists, append one JSONL line to the project health history file (for example, `.log/health-history.jsonl` or a user approved path):

```json
{"ts":"2026-12-03T14:30:00Z","branch":"main","score":9.1,"typecheck":10,"lint":8,"test":10,"deadcode":7,"shell":10,"duration_s":23}
```

Set any skipped category to `null`.

## Trends

- Compare a run only with a prior run that has the exact same set of scored categories.
- If coverage differs, say "Coverage changed, scores are not comparable."
- On the first scored run, say "First health check, no trend data yet."

## Recommendations

Rank by weight times (10 minus score), highest first. Show only categories below 10.

## Important rules

1. Run the project's own tools. Do not replace their output with your own analysis.
2. Read only. Never fix issues.
3. Skipped is not failed. A tool that ran and failed is ERROR or FAILED.
4. Show raw output for failures (tail only).
5. Never show 10/10 for a run where no checks ran.
