# Metadata: Framework Documentation Generator Prompt

## AI Assistant Compatibility

- LLM: Gemini 4 Neon
- Tested With: Aider
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)
  - GPT-4 (with modifications)

## SDLC Phase

- Phase: Documentation
- Sub-Phase: Framework Documentation Distillation, Framework Detection, and Diagram Generation
- Workflow: Post Scaffolding and Standalone Documentation

## Complexity Rating

- Complexity: High
- Cognitive Load: High
- Technical Depth: Requires understanding of documentation source structures, raw source fetching, sha based diffing, framework detection indicators, and PlantUML validation

## Usage Guidelines

- Prerequisite: Framework detection via `references/framework-detection.md` (generation); an existing distilled tree (update workflow); `/ask` mode with target project files (PlantUML workflow)
- Requires:
  - Network access to `raw.githubusercontent.com` and `api.github.com` (for doc distillation and updates)
  - A confirmed documentation ref (branch or release tag) and `upgrading.md` / `upgrade-notes/` on ref bumps
  - Relevant project source files and a PlantUML renderer or validator (for PlantUML diagrams)

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes
- Requires Contextual Awareness: High
- Command Driven: Yes (`$documentation-framework-docs`, `#generate-framework-docs`, `#update-framework-docs`, `#generate-plantuml-diagram`, `#framework-docs-status`)
- Diagram Support: PlantUML

## Best Practices

- Load `references/gotchas.md` and `references/rules.md` before starting any workflow.
- Resolve raw paths and refs through the GitHub contents API and diff updates strictly by `sha`.
- Validate generated PlantUML syntax before presenting diagrams for review.

## Potential Challenges

- Reference drift between `SKILL.md` and `references/` files.
- Bot protection on rendered docs websites or PlantUML theme incompatibility across renderers.
- Oversized topic files when large source pages are not split.

## Recommended Mitigation Strategies

- Keep `SKILL.md` lean and treat `references/` as the single source of truth for gotchas, templates, rules, and detection steps.
- Fetch exclusively from raw endpoints (`raw.githubusercontent.com`, `api.github.com`) and verify every fetch.
- Split source pages over ~40 KB and verify PlantUML renderer compatibility early.

## Version

- Current Version: 1.1.1
- Last Updated: 2026-12-06
- Stability: Experimental
