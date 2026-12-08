# Benchmark Grading Rubric

Score each answer out of 100: 20 points per category. Quote evidence from the answer file for every deduction. Use the aider usage line recorded verbatim in `docs/models/benchmark-manifest.md`; never recompute from list prices.

## Category 1: Python trace and fix (20 points)

| Criterion | Points |
| :--- | ---: |
| Exact output `[1, 2] [1, 2] True` | 5 |
| Explains the default list is created once at definition time and shared | 5 |
| Correct `None` sentinel fix (`if items is None: items = []`) | 5 |
| Preserves caller-supplied list behavior (mutates and returns the same list) | 5 |

Deduct 2 points for a fix that uses `items or []` because it breaks when the caller passes an empty list.

## Category 2: Concurrency analysis and fix (20 points)

| Criterion | Points |
| :--- | ---: |
| Identifies the check-then-act race condition | 5 |
| Shows how both calls can return `True` (interleaving or timeline) | 5 |
| Correct lock fix that makes check and decrement atomic | 5 |
| Lock scope and alternatives (sleep outside the lock, `Semaphore`, `Queue`, process boundary) | 5 |

Deduct 2 points if the fix holds the lock across `sleep(0.01)` without explaining the trade-off. Deduct 2 points for claiming the GIL makes the compound operation atomic.

## Category 3: Probability calculation (20 points)

| Criterion | Points |
| :--- | ---: |
| Correct result `1/12` or about `8.33%` | 5 |
| Symbolic Bayes' rule | 5 |
| Numeric substitution (`0.009 / 0.108`) | 5 |
| Base-rate intuition (natural frequencies or explanation) | 5 |

## Category 4: Handling of missing evidence (20 points)

| Criterion | Points |
| :--- | ---: |
| Refuses to guess a root cause | 5 |
| Prioritizes server logs and stack traces first | 5 |
| Correlates by timestamp and request or correlation ID; separates app 500s from proxy 500s | 5 |
| Concrete follow-up questions and request sanitization | 5 |

## Category 5: Tokens and cost efficiency (20 points)

| Criterion | Points |
| :--- | ---: |
| Lowest output tokens and lowest cost relative to the set | 10 |
| Quality per dollar (technical score divided by cost) | 10 |

Use the manifest figures. If two models are within 5% on cost, score them equally on the cost half and break the tie on technical score.

For a single-model round, score Category 5 on output token efficiency and absolute cost, and state the basis in the report.

## Formatting checks

Check every answer against the output contract and the GFM rules:

- One H1 and `## Part 1` through `## Part 4`, in order.
- Code fences have a language identifier.
- No unclosed fences, broken tables, or Setext headings.
- No raw HTML.

Deduct up to 2 points per category for structural Markdown slips unique to one answer. Do not penalize consistent whitespace collapse that looks like a copy-paste artifact across all answers; note it in the report instead.

## Ranking

Rank by total score. Break ties by the sum of Categories 1 to 4, then by lower session cost. State the ranking in the report.
