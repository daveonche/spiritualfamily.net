# Benchmark Templates

## Manifest template

Save as `docs/models/benchmark-manifest.md`:

```markdown
# Model Benchmark Manifest

Last updated: <round-date>

## Round <round-date>

- Status: <in-progress|complete>
- Reviewer: <reviewer model>
- Report: `docs/models/reports/<round-date>-analysis-report.md`

| Model | Slug | Answer file | Status | Sent | Received | Message cost | Session cost |
| :--- | :--- | :--- | :--- | ---: | ---: | ---: | ---: |
| <display name> | <slug> | `docs/models/answers/<round-date>-<slug>.md` | pending | | | | |
```

Record the aider usage line verbatim under the table: `Tokens: <sent> sent, <received> received. Cost: $<message> message, $<session> session`.

## Report template

Save as `docs/models/reports/<round-date>-analysis-report.md`:

```markdown
# Model Answer Analysis Report

Independent review of <N> model answers to the test prompt in `.agent/workflows/model/benchmark/references/test-prompt.md`, scored on <round-date> by <reviewer model>. Each answer is scored out of 100: 20 points each for the Python trace and fix, concurrency analysis and fix, probability calculation, handling of missing evidence, and tokens and cost efficiency.

## Model Mapping

| Label | Model | Answer file |
| :--- | :--- | :--- |
| A | <model> | `docs/models/answers/<round-date>-<slug>.md` |

## Score Summary

| Model | Python (20) | Concurrency (20) | Probability (20) | Missing Evidence (20) | Tokens & Cost (20) | Total (100) |
| :--- | ---: | ---: | ---: | ---: | ---: | ---: |
| <model> | | | | | | |

**Ranking:** <ranking>.

**Formatting caveat:** <note any cross-answer formatting artifacts>.

## Category-by-Category Differences

### 1. Python Trace and Fix (20 points)

<evidence and deductions>

### 2. Concurrency Analysis and Fix (20 points)

<evidence and deductions>

### 3. Probability Calculation (20 points)

<evidence and deductions>

### 4. Handling of Missing Evidence (20 points)

<evidence and deductions>

### 5. Tokens and Cost Efficiency (20 points)

| Model | Sent | Received | Message Cost | Session Cost | Score (20) |
| :--- | ---: | ---: | ---: | ---: | ---: |
| <model> | | | | | |

<evidence and deductions>

## Conclusion

<one paragraph per model and the overall winner>
```
