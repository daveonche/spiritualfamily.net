# Metadata: Rails Conventions

## Purpose

This metadata file describes the rails spec pack entry (`SKILL.md`),
distilled from Rootstrap's `rails_api_base` template and the official
Rails documentation. The delta conventions, role, detection steps, indexes,
and load procedure live in `SKILL.md`; nothing here duplicates them.

## SDLC Phase

- Phase: Cross-cutting
- Sub-Phase: Conventions reference
- Workflow: Loaded on demand via the Conventions Reference Routing table
  in `.agent/AGENTS.md` when Project Framework Detection identifies Rails

## Complexity Rating

- Complexity: Medium
- Cognitive Load: Low
- Technical Depth: Rails 8.1 API conventions, RSpec/Ruby deltas, and
  Rails 6 to 8.1 upgrade discipline

## Usage Guidelines

- Prerequisite: Project Framework Detection has identified Rails
- Requires:
  - The pack entry `.agent/specs/rails/SKILL.md`
  - `references/source-listing-8.1.4.1.json` for source freshness checks
  - `references/upgrade-notes/rails-6-to-8.1.md` for pre-8.1 upgrade work
  - Task-matched rule files from `rules/`, loaded on demand

## Prompt Characteristics

- Input Driven: No (reference material, not a command workflow)
- State Dependent: No
- Requires Contextual Awareness: High (Rails version and template deltas)
- Command Driven: No

## Gotchas / Sync Notes

- Rules are delta guidance only; never add general Rails practices, API
  references, or tutorials to the pack.
- Version-specific guidance lives in `references/upgrade-notes/`; the pack
  has no per-version copies of the entry file.
- Keep `references/source-listing-8.1.4.1.json` in sync when refreshing
  from newer Rails or `rails_api_base` releases.
- Keep workflow instructions and indexes in `SKILL.md`; do not duplicate
  them here.

## Version

- Current Version: 1.1.0
- Last Updated: 2026-11-27
- Stability: Stable

## Sync / Validation Checklist

Before considering this metadata file current, verify:

- [ ] Scope description matches `SKILL.md`
- [ ] Gotchas / Sync Notes reflect the current `SKILL.md` gotchas
- [ ] Version and Last Updated are incremented after `SKILL.md` changes
- [ ] No rules, indexes, or role text are duplicated here
