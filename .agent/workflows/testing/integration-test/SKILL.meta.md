# Metadata: # Integration Testing Prompt

## AI Assistant Compatibility

- Tested With:
  - Aider
- LLM: Gemini 4 Neon
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)
  - GPT-4 (with workflow adaptation)

## SDLC Phase

- Phase: Testing & Verification
- Sub-Phase: Per-story integration validation (quality gate, on demand)
- Workflow: Integration testing of a story's composed steps (activated via `$testing-integration-test S<X.Y>`)

## Complexity Rating

- Complexity: High
- Cognitive Load: Medium-High
- Technical Depth: Seam mapping, mocking-boundary discipline, contract and error-path validation

## Usage Guidelines

- Prerequisite: the story's steps implemented and unit-tested (Phase 4A/4B or 7A/7B iteration loop complete for that story)
- Requires:
  - Story steps report and sprint story (acceptance criteria)
  - Implementation files for all of the story's steps
  - Dependency definition file and test runner config
- Assumptions: a dedicated test database or equivalent real collaborators are available; the developer verifies all outputs
- Modes: the prompt manages its own `/ask`/`/code` transitions

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes
- Requires Contextual Awareness: High
- Command Driven: Yes (`$testing-integration-test S<X.Y>` plus `#integration-test-status`)
- Diagram Support: None
- Chained Workflow: No (on-demand quality gate, not a chain phase)

## Best Practices

- Map and approve seams and the test plan before writing any test code.
- Assert through public entrypoints with at most three assertions per test.
- Copy fixtures from real API responses and record their provenance.

## Potential Challenges

- A seam that seems to require doubling an internal collaborator.
- Flaky tests caused by shared state or waits instead of runner facilities.
- Contract drift between layers that mocked unit tests cannot catch.

## Recommended Mitigation Strategies

- Flag such seams as design smells in the report rather than mocking internals.
- Isolate state per test and drive async behavior through the test runner.
- Iterate the suite to green and quarantine residual flakes with a report note.

## Command Behavior

- `$testing-integration-test S<X.Y>`: Starts or resumes the integration testing workflow for the story — context verification, seam mapping, test plan, implementation, report save, handoff.
- `#integration-test-status`: Reports progress only. It NEVER advances the workflow, skips steps, or changes state.

## Gotchas / Sync Notes

- Quality gate, not a chain phase: invoked per story, after that story's implementation/unit-test loop; referenced from both chains' Quality Gates tables.
- Scope is integration only: unit testing is `$testing-unit-test`; E2E journeys are `$testing-e2e-test` (sprint close).
- The sentinel line `<!-- sentinel: testing/integration-test -->` must remain the final content line of SKILL.md; the orchestrator quotes it to detect truncated loads.
- The pack's gotchas, templates, and rules live in `references/` and must stay in sync with SKILL.md.

## Version

- Current Version: 1.1.0
- Last Updated: 2026-12-07
- Stability: Experimental

## Purpose

This metadata file describes the integration testing prompt. The workflow steps, core rules, and validation checklist are defined in SKILL.md.

## Sync / Validation Checklist

Before considering this metadata file current, verify:

- [ ] Command Behavior matches the commands in SKILL.md
- [ ] Gotchas / Sync Notes reflect the current SKILL.md gotchas
- [ ] Version and Last Updated are incremented after SKILL.md changes
- [ ] references/ gotchas, templates, and rules stay in sync with SKILL.md
- [ ] No workflow details, core rules, or validation points are duplicated here
