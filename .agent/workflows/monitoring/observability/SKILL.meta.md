# Metadata: # Monitoring / Observability Prompt

## AI Assistant Compatibility

- Tested With:
  - Aider
  - LLM: Gemini 4 Neon
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)
  - GPT-4 (with workflow adaptation)

## SDLC Phase

- Phase: Operations & Observability
- Sub-Phase: Always-on monitoring stack (conditional chain phase)
- Workflow: SLIs/SLOs, instrumentation, dashboards, alerting, runbooks, on-call, chaos validation (activated via `$monitoring-observability`)

## Complexity Rating

- Complexity: High
- Cognitive Load: High
- Technical Depth: SLO/error-budget definition, three-pillar instrumentation, multi-burn-rate alerting, runbook authoring, chaos validation

## Usage Guidelines

- Prerequisite: at least one service running in staging or production
- Requires:
  - Services and their user-facing functionality
  - Performance expectations (or staging proxy baselines)
  - Monitoring platform details (or a selection decision)
  - On-call availability and escalation contacts
- Assumptions: dashboards/alerts live in the monitoring platform; runbooks and SLO definitions live in the repo; the developer verifies all outputs
- Modes: the prompt manages its own `/ask`/`/code` transitions

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes
- Requires Contextual Awareness: High
- Command Driven: Yes (`$monitoring-observability` plus `#observability-status`)
- Diagram Support: None
- Chained Workflow: Yes (conditional phase: Phase 10 scaffolding, Phase 4B.7 post-scaffolding)

## Best Practices

- Define SLIs and SLOs from measured baselines with computed error budgets before instrumenting or alerting.
- Instrument the three pillars with one trace ID spanning metrics, logs, and traces.
- Build the stack in order: instrument, dashboards, alerts, runbooks, on-call, chaos validation.

## Potential Challenges

- Alert fatigue from noisy or threshold-only alerts trains the team to ignore pages.
- Dashboard sprawl hides the investigation path from alert to root cause.
- First deployments lack production baselines, inviting vanity SLO targets.

## Recommended Mitigation Strategies

- Prune noisy alerts ruthlessly and raise thresholds from observed baselines.
- Keep a three-level dashboard hierarchy navigable from alert to root cause in under two minutes.
- Use staging data as a proxy baseline and recalibrate after 48 to 72 hours of production traffic.

## Command Behavior

- `$monitoring-observability`: Starts or resumes the monitoring/observability workflow — context verification, SLIs/SLOs, instrumentation, dashboards, alert strategy, runbooks, on-call, chaos validation, artifact save.
- `#observability-status`: Reports progress only. It NEVER advances the workflow, skips steps, or changes state.

## Gotchas / Sync Notes

- Conditional chain phase: Phase 10 in the project scaffolding chain, Phase 4B.7 in the post-scaffolding chain; always-on cadence, not release-bound.
- Covers the monitoring/observability TODO item in both chains; release-specific rollback triggers stay in `$deployment-release` STEP 6; incident command and postmortem facilitation is covered by `$incident-response`, whose foundations are this skill's STEP 7.
- The sentinel line `<!-- sentinel: monitoring/observability -->` must remain the final content line of SKILL.md; the orchestrator quotes it to detect truncated loads.
- The pack's gotchas, templates, and rules live in `references/` and must stay in sync with SKILL.md.

## Version

- Current Version: 1.2.0
- Last Updated: 2026-12-07
- Stability: Experimental

## Purpose

This metadata file describes the monitoring/observability prompt. The workflow steps, core rules, and validation checklist are defined in SKILL.md.

## Sync / Validation Checklist

Before considering this metadata file current, verify:

- [ ] Command Behavior matches the commands in SKILL.md
- [ ] Gotchas / Sync Notes reflect the current SKILL.md gotchas
- [ ] Version and Last Updated are incremented after SKILL.md changes
- [ ] No workflow details, core rules, or validation points are duplicated here
- [ ] references/ files (gotchas, templates, rules) stay in sync with SKILL.md
