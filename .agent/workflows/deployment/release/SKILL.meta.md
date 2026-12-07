# Deployment and Release Prompt Metadata

## AI Assistant Compatibility

- Tested With:
  - Aider
  - LLM: Gemini 4 Neon
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)
  - GPT-4 (with workflow adaptation)

## SDLC Phase

- Phase: CI/CD, Deployment, and Operations
- Sub-Phase: Continuous pipeline design/hardening (Track A) and conditional production release (Track B)
- Workflow: Unified GitHub Actions pipeline audit/design and safe production deployment with Coolify spec integration (activated via `$deployment-release`)

## Complexity Rating

- Complexity: High
- Cognitive Load: High
- Technical Depth: SHA pinning verification, least privilege permissions, tiered test design, Coolify alignment, strategy selection, backward compatible migrations, rollback triggers, performance gating

## Usage Guidelines

- Prerequisite: none for Track A (per PR CI/CD work); sprint close gates passed (`$testing-e2e-test`, `$code-pentest`) for Track B (production release)
- Requires:
  - CI/CD workflows (`.github/workflows/`), when present, and `.agent/specs/references/ci-cd-best-practices.md`
  - Deployment/infrastructure config and `.agent/specs/coolify/SKILL.md` when targeting Coolify
  - Release scope, migrations (if any), and monitoring details for Track B
- Uses progressive disclosure: core `SKILL.md` plus `references/gotchas.md`, `references/templates.md`, and `references/rules.md`
- Modes: manages explicit `/ask` and `/code` transitions

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes
- Requires Contextual Awareness: High
- Command Driven: Yes (`$deployment-release` plus `#release-status`)
- Diagram Support: None
- Chained Workflow: Yes (Track A on demand per PR; Track B conditional Phase 11 scaffolding and Phase 4B.8 post scaffolding)

## Best Practices

- Load `references/gotchas.md` before starting and load `references/templates.md` and `references/rules.md` on demand
- Verify every `uses` action SHA with `git --no-pager ls-remote` and validate workflows with `actionlint` before merging
- Load `.agent/specs/coolify/SKILL.md` and run its freshness check whenever the target deploys on Coolify
- Enforce the mandatory approval pause between staging verification and production cutover

## Potential Challenges

- Unverified or mutable GitHub Action references introducing supply chain risk
- Reference files (`gotchas.md`, `templates.md`, `rules.md`) drifting out of sync with `SKILL.md`
- Coolify instance backups mistaken for full application or volume backups
- Breaking schema migrations blocking rollback during a deployment window

## Recommended Mitigation Strategies

- Require `.agent/specs/references/ci-cd-best-practices.md` in Step 1 and run `actionlint` plus SHA verification in Step 3
- Review `references/` files whenever `SKILL.md` changes and keep `<!-- sentinel: deployment/release -->` as the final line of `SKILL.md`
- Pair Coolify deployments with matched rules from `.agent/specs/coolify/SKILL.md` (backups, persistent storage, health checks, notifications, and MCP tools)
- Enforce add, backfill, switch, and drop phases across releases with verified backups and tested rollback scripts

## Version

- Current Version: 1.1.0
- Last Updated: 2026-12-06
- Stability: Experimental
