# Metadata: # iOS Project Conventions

## Purpose

This metadata file describes the ios spec pack entry (`SKILL.md`), which
indexes distilled iOS design review, real device QA, and debug bridge
regeneration rules. The delta
conventions, role, detection steps, indexes, and load procedure live in
`SKILL.md`; nothing here duplicates them.

## SDLC Phase

- Phase: Cross-cutting
- Sub-Phase: Conventions reference
- Workflow: Loaded on demand via the Conventions Reference Routing table
  in `.agent/AGENTS.md` when Project Framework Detection identifies iOS

## Complexity Rating

- Complexity: Low
- Cognitive Load: Low
- Technical Depth: iOS/Swift toolchain

## Usage Guidelines

- Prerequisite: Project Framework Detection has identified iOS
- Requires:
  - The pack entry `.agent/specs/ios/SKILL.md`
  - Rule files under `.agent/specs/ios/rules/` loaded on demand

## Prompt Characteristics

- Input Driven: No (reference material, not a command workflow)
- State Dependent: No
- Requires Contextual Awareness: High (iOS/Swift toolchain versions)
- Command Driven: No

## Gotchas / Sync Notes

- Placeholder pack: do not fill it with general iOS practices, API
  references, or tutorials; content arrives via distillation.
- Version-specific guidance belongs in `references/`, never in per-version
  copies of the entry file.
- Keep workflow instructions and indexes in `SKILL.md`; do not duplicate
  them here.
- Distilled from upstream gstack VERSION 1.116.0.0 (ios-design-review,
  ios-qa, ios-fix, ios-clean, ios-sync); provenance in
  `references/source-listing-1.116.0.0.json`.

## AI Assistant Compatibility

- LLM: SubQ Savant 1.5
- Tested With: Aider

## Version

- Current Version: 0.3.2
- Last Updated: 2026-12-28
- Stability: Active

## Sync / Validation Checklist

Before considering this metadata file current, verify:

- [ ] Scope description matches `SKILL.md`
- [ ] Gotchas / Sync Notes reflect the current `SKILL.md` gotchas
- [ ] Version and Last Updated are incremented after `SKILL.md` changes
- [ ] No rules, indexes, or role text are duplicated here
