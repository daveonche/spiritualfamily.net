# Benchmark Rules

Consolidated rules for `$model-benchmark`.

## Isolation

1. One model under test per session.
2. Before each model test: `/clear`, then load only the test prompt.
3. After each model test: `/drop` the test prompt and the answer file, then `/clear`.
4. Never load another model's answer file in a model-under-test session.
5. The reviewer runs in a fresh session and loads every answer file only after all models are tested.

## Round inputs

1. Round date comes from the Date Source command.
2. Model slugs follow the slug rule in `SKILL.md`.
3. The manifest is the source of truth for status, paths, and metrics.
4. The reviewer must not be a model under test.

## Answer files

1. Path: `docs/models/answers/<round-date>-<model-slug>.md`.
2. The answer file is the only deliverable from the model under test.
3. Validate the output contract before review.
4. Mark invalid answers `invalid` and exclude them from the ranking.

## Grading

1. Use `references/grading.md` exactly.
2. Quote evidence for every deduction.
3. Use the aider usage line recorded verbatim in the manifest.
4. Rank by total score, then technical score, then lower session cost.

## Report and commit

1. Report path: `docs/models/reports/<round-date>-analysis-report.md`.
2. Update the manifest to `complete` and record the report path.
3. Commit per the Commit Discipline in `.agent/AGENTS.md`, including the manifest, answer files, report, and `docs/workflow_state.md`.
4. Update `docs/workflow_state.md` in the same step as the commit.
