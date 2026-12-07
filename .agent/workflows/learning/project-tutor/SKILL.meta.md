# Metadata: # AI Code Tutor Prompt

## AI Assistant Compatibility

- Tested With: Aider
- LLM: Gemini 4 Neon
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)
  - GPT-4

## SDLC Phase

- Phase: Learning
- Sub-Phase: Codebase Tutorial
- Workflow: On-demand tutorial (standalone `$learning-project-tutor` command)

## Complexity Rating

- Complexity: Medium
- Cognitive Load: Medium
- Technical Depth: Requires codebase analysis from user-provided files and
  interactive component-by-component explanation

## Usage Guidelines

- Prerequisite: Run in `/ask` mode; no code changes required
- Requires:
  - Target code files or directories added via `/read-only` (key entry
    points, not the entire repository)
  - User availability to answer questions at each stop point
  - User confirmation that requested files are loaded before analysis

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes (deep dives build on the overview stage)
- Requires Contextual Awareness: Medium
- Command Driven: Yes ($learning-project-tutor)
- Diagram Support: None

## Command Behavior

- `$learning-project-tutor`: Starts the interactive tutorial — mode
  verification, context verification, high-level overview, component deep
  dives, improvement analysis with learning path, then revisit-or-end check.

## Best Practices

- Map large repositories with one bounded listing before loading files.
- Load one component batch at a time and drop finished files before loading the next batch.
- Keep explanations and optimization ideas grounded in loaded files only.

## Potential Challenges

- Reference drift between `SKILL.md` and `references/` (`gotchas.md`, `templates.md`, `rules.md`).
- Context inflation when users ask to explain an entire repository at once.

## Recommended Mitigation Strategies

- Review `references/` whenever `SKILL.md` changes and keep templates authoritative in `references/templates.md`.
- Enforce the map, sample, and drop loop so token usage stays flat across components.
- Keep `<!-- sentinel: learning/project-tutor -->` as the final content line of `SKILL.md`.

## Version

- Current Version: 1.1.0
- Last Updated: 2026-12-06
- Stability: Experimental

## Purpose

This metadata file describes the AI code tutor skill. Workflow steps, stage
details, and stop points are defined in SKILL.md.

## Sync / Validation Checklist

Before considering this metadata file current, verify:

- [ ] Command description matches SKILL.md
- [ ] Gotchas / Sync Notes reflect the current SKILL.md behavior
- [ ] Version and Last Updated are incremented after SKILL.md changes
- [ ] No workflow steps or stage details are duplicated here
