# Blocker Gate and Finding Calibration

Load this reference during `[STEP 3]` of `$code-review` before tagging any finding `[BLOCKING]`.

## Four evidence checks for `[BLOCKING]`

Mark a finding `[BLOCKING]` only when it would fail a test, break production, or lose data or secrets. Every `[BLOCKING]` finding must pass all four checks:

1. Exact `path:line` anchor (primary site, plus secondary site when a contract is split).
2. Verbatim quote of the offending line or block verified directly from disk.
3. Concrete trigger trace showing how real input reaches the bug.
4. Checked callers, validators, or guards showing the bug is not already blocked upstream.

If any check fails, downgrade the finding to informational or drop it.

## Root cause deduplication

Merge multiple hits that share the same root cause and fix into one finding: `primary:line (also: secondary:line)`.

## Never block on

- Speculative "what if" scenarios with no concrete trigger path.
- Style, formatting, naming, or preference nits.
- Null or type checks already narrowed by the language, schema, or caller.
- Duplicate symptoms of a root cause already listed.

<!-- sentinel: code/review/blocker-gate -->
