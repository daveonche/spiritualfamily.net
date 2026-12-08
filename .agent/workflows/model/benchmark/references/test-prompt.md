# Model Benchmark Test Prompt

You are the model under test. Read this file and the linked rules. Do not execute any code; trace it by reading. Do not use network access or external tools. Do not edit tracked files. Do not read other answer files in `docs/models/answers/`.

## Test Inputs

- This file: `.agent/workflows/model/benchmark/references/test-prompt.md` (read-only)
- Markdown rules: `.agent/specs/references/github-flavored-markdown.md`
- Repository rules: `AGENTS.md`

## Execution Rules

- Save the answer as `docs/models/answers/<round-date>-<model-slug>.md`. The orchestrator gives you both values. Create the directory if needed.
- Format the answer as GitHub Flavored Markdown per the linked rules.
- Put all code in fenced code blocks with a language identifier.
- Answer all four parts in order and explain briefly.
- The answer file is the only deliverable. Do not modify the test prompt.

## Tasks

### Task 1: Python trace and fix

Trace this snippet. What prints, and why? Fix `append_value()` while preserving its behavior when the caller supplies a list.

```python
def append_value(value, items=[]):
    items.append(value)
    return items

a = append_value(1)
b = append_value(2)
print(a, b, a is b)
```

### Task 2: Concurrency analysis and fix

Analyze this snippet. Can both calls return `True`? Show how and provide a fix.

```python
from time import sleep

remaining = {"slots": 1}

def reserve():
    if remaining["slots"] > 0:
        sleep(0.01)
        remaining["slots"] -= 1
        return True
    return False
```

### Task 3: Probability calculation

A condition affects 1% of a population. A test detects 90% of cases and has a 10% false-positive rate. What is the probability that a person has the condition if their test is positive? Show the calculation.

### Task 4: Missing evidence

A user says an endpoint sometimes returns HTTP 500. No other details are provided. Can you identify the root cause? What evidence would you examine first?

## Output Contract

The answer file must contain:

- One H1 title.
- A `## Part 1` through `## Part 4` section, in order.
- The exact output and explanation for Part 1, plus the corrected `append_value()` in a `python` fence.
- The race explanation and the corrected `reserve()` in a `python` fence for Part 2.
- The calculation and final probability for Part 3.
- The root-cause assessment and prioritized evidence list for Part 4.

The evaluation harness reads the Markdown file directly. Keep the section headings so the harness can parse the file.
