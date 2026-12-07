# Metadata: # Project README Generator Prompt

## AI Assistant Compatibility

- Tested With: Aider
- LLM: Gemini 4 Neon
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)
  - GPT-4

## SDLC Phase

- Phase: Documentation
- Sub-Phase: Project README
- Workflow: On-demand README generation/update (standalone `$documentation-project-README` command)

## Complexity Rating

- Complexity: Medium
- Cognitive Load: Medium
- Technical Depth: Requires cross-checking generated content against
  package/config files and code structure

## Usage Guidelines

- Prerequisite: Relevant project files in context (package/config files,
  existing `README.md`, docs)
- Requires:
  - Package/config files for commands and technologies
  - Existing `README.md` if present (manual content must be preserved)
  - `docs/requirements.md`, `docs/tech_stack.md`,
    `docs/architecture/architecture.md`, `docs/user_stories.md` when present
  - `/code` mode only if saving the README directly

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes (update mode depends on existing README content)
- Requires Contextual Awareness: High
- Command Driven: Yes ($documentation-project-README)
- Diagram Support: None

## Command Behavior

- `$documentation-project-README`: Starts the README workflow — context
  setup, analysis, generation, validation loop, then output as a saved
  file (requires `/code` mode) or a copyable markdown block.

## Best Practices

- Preserve manually maintained sections when updating an existing `README.md`.
- Extract exact commands and versions from config files, scripts, and root `AGENTS.md`.
- Consolidate repeated setup recipes with section links to prevent documentation drift.

## Potential Challenges

- Reference drift between `SKILL.md` and `references/` (`gotchas.md`, `templates.md`, `rules.md`).
- Overwriting manually curated sections when refreshing an established `README.md`.

## Recommended Mitigation Strategies

- Keep templates authoritative in `references/templates.md` and review `references/` whenever `SKILL.md` changes.
- Validate every generated command, path, and preserved section against loaded files in Step 4 before saving.
- Keep `<!-- sentinel: documentation/project-README -->` as the final content line of `SKILL.md`.

## Version

- Current Version: 1.1.0
- Last Updated: 2026-12-06
- Stability: Experimental

## Purpose

This metadata file describes the project README generator skill. Workflow
steps, README structure, and gotchas are defined in SKILL.md.

## Sync / Validation Checklist

Before considering this metadata file current, verify:

- [ ] Command description matches SKILL.md
- [ ] Gotchas / Sync Notes reflect the current SKILL.md gotchas
- [ ] Version and Last Updated are incremented after SKILL.md changes
- [ ] No workflow steps, README structure, or gotcha details are duplicated here
