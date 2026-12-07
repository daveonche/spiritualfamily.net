# Metadata: Initial Project Requirements Management Prompt

## AI Assistant Compatibility

- Tested With: Aider
- LLM: Gemini 4 Neon
- Potential Compatible Assistants:
  - Other modern LLMs (the interactive workflow may require minor prompt adaptations)

## SDLC Phase

- Phase: Requirements
- Sub-Phase: Initial Requirements Definition
- Workflow: Project Scaffolding Sprint Workflow Chain (requirements stage; activated via `$requirements-initial-project`)

## Complexity Rating

- Complexity: Medium
- Cognitive Load: Moderate
- Technical Depth: Requires understanding of requirements engineering
  principles (atomicity, ID uniqueness, assumption marking)

## Usage Guidelines

- Prerequisite: project idea or problem statement (minimal or ambiguous
  ideas are fine; the workflow asks clarifying questions)
- Helpful inputs:
  - Clear project vision
  - Basic project context
  - Understanding of target users
  - Desired feature set outline
- Modes: interactive, step-by-step execution in `/ask`; switch to `/code`
  only for the 'save to file' step, then return to `/ask`
- Default output: `docs/requirements/core_requirements.md` (custom path on
  request)

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes (checklist-based status tracking across both workflows)
- Requires Contextual Awareness: Moderate
- Command Driven: Yes ($requirements-initial-project activation; #generate-requirements, #modify-requirements, #requirements-status)
- Diagram Support: None

## Best Practices

- Ground initial requirements in the Phase 1 Vision Statement Document (`docs/vision/project_vision.md`) when available.
- Keep each requirement atomic, testable, and focused on what is needed rather than implementation details.
- Load `references/gotchas.md`, `references/templates.md`, and `references/rules.md` on demand rather than duplicating them in `SKILL.md`.

## Potential Challenges

- Reference drift between `SKILL.md` and the supporting files under `references/`.
- Accidental assumption creep when users supply brief project ideas.
- Mode mismatch when switching between `/ask` review steps and `/code` save steps.

## Recommended Mitigation Strategies

- Keep formats, interactive menus, checklists, gotchas, and rules authoritative in `references/` and link them from `SKILL.md`.
- Enforce the four `[VALIDATE]` checks before every approval gate and allow `[Assumed]` items only after explicit option 2 selection.
- Preserve the explicit `/ask` and `/code` `[STOP]` gates around every file save.

## Version

- Current Version: 1.3.0
- Last Updated: 2026-12-06
- Stability: Beta
- Changes: Restructured `SKILL.md` to the workflow pack skeleton, extracted `references/gotchas.md`, `references/templates.md`, and `references/rules.md`, and updated compatibility metadata to Gemini 4 Neon.
