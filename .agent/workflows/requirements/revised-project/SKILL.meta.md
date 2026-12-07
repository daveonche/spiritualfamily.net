# Metadata: Requirements Revision Prompt

## AI Assistant Compatibility

- Tested With: Aider
- LLM: Gemini 4 Neon
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)
  - GPT-4

## SDLC Phase

- Phase: Requirements
- Sub-Phase: Requirements Revision
- Workflow: On-demand revision (standalone `$requirements-revised-project` command)

## Complexity Rating

- Complexity: Low
- Cognitive Load: Low
- Technical Depth: Requires dependency/impact checking and sequential
  renumbering of requirements

## Usage Guidelines

- Prerequisite: Existing requirements document in context
- Requires:
  - The requirements file to revise (e.g., `docs/requirements/core_requirements.md`)
  - User selections for each requirement (revise/remove/add)
- Modes: `/ask` for the interactive revision loop; `/code` only when saving
  the revised file

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes (each revision builds on the current list)
- Requires Contextual Awareness: Moderate
- Command Driven: Yes (`$requirements-revised-project`, `#revised-project-status`)
- Diagram Support: None

## Best Practices

- Keep existing requirement IDs unchanged until Step 5 so dependency checks stay clear.
- Validate clarity and testability on every revised or added requirement before confirming it.
- Keep workflow steps and output templates authoritative in `SKILL.md` and `references/`.

## Potential Challenges

- Removing a requirement without checking cross references can leave orphaned dependencies.
- Drift between `SKILL.md` and `references/` files after later edits.
- Users requesting edits inside an active workflow chain instead of standalone mode.

## Recommended Mitigation Strategies

- Require an explicit dependency and impact check in Step 4 before confirming removals or rewrites.
- Review `references/gotchas.md`, `references/templates.md`, and `references/rules.md` whenever `SKILL.md` changes.
- Direct chain based requirement changes back to the active chain's own phases.

## Version

- Current Version: 1.1.0
- Last Updated: 2026-12-07
- Stability: Experimental

## Purpose

This metadata file describes the requirements revision skill. Workflow
steps and the output template are defined in SKILL.md.

## Sync / Validation Checklist

Before considering this metadata file current, verify:

- [ ] Command description matches SKILL.md
- [ ] Gotchas / Sync Notes reflect the current SKILL.md behavior
- [ ] Version and Last Updated are incremented after SKILL.md changes
- [ ] No workflow steps or output template details are duplicated here
