# Model Benchmark Skill Metadata

## AI Assistant Compatibility

- LLM: DeepSeek V4.1 Flash 1017
- Tested With: Aider

## SDLC Phase

Evaluation and quality assurance, after implementation and before release.

## Complexity Rating

Moderate. The workflow has six steps, a per-model loop, and a separate reviewer session, but each step is mechanical.

## Usage Guidelines

- Activate with `$model-benchmark`.
- Use `#benchmark-status` to read the manifest and report progress.
- Run one model under test per session.
- Use an independent reviewer model for grading.

## Prompt Characteristics

- Staged, with `[STOP]` gates at every user decision.
- Isolation-first: drop and clear between models.
- Evidence-based grading with a fixed rubric.
- Manifest-driven state.

## Best Practices

- Keep the test prompt read-only during a round.
- Record harness token and cost figures immediately after each model test.
- Validate answer files before the review.
- Quote evidence for every deduction.

## Potential Challenges

- Cross-model contamination if the session is not cleared.
- Reviewer bias if the reviewer is one of the models under test.
- Missing or malformed answer files.
- Inconsistent token and cost figures.
- Reference drift between `SKILL.md` and `references/`.

## Recommended Mitigation Strategies

- Enforce `/drop` then `/clear` after every model.
- Warn and refuse a reviewer that is under test.
- Validate the output contract and mark invalid answers.
- Ask for harness figures and record them in the manifest.
- Keep the rubric and templates in `references/` and update them with the skill.

## Version

- Current Version: 1.0.2
- Last Updated: 2026-12-08
- Stability: Experimental
