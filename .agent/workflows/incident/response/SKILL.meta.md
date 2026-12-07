# Metadata: Incident Response Prompt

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
- Sub-Phase: Incident Response
- Workflow: Incident command and postmortem facilitation (activated via `$incident-response`)

## Complexity Rating

- Complexity: High
- Cognitive Load: High
- Technical Depth: Severity triage under pressure, incident communication cadence, mitigation coordination with human-approved changes, timeline discipline, blameless postmortem facilitation

## Usage Guidelines

- Prerequisite: an active or recent incident — a firing alert, user report, or production anomaly with impact evidence
- Requires:
  - Incident description and impact evidence (alerts, dashboards, error rates, user reports)
  - On-call availability and escalation contacts (from `docs/operations/on-call.md` when present)
  - Runbooks for affected services (from `docs/operations/runbooks/` when present)
- Assumptions: dashboards and alerting live in the monitoring platform; incident artifacts live in the repo; the developer verifies all outputs and approves every change
- Modes: the prompt manages its own `/ask`/`/code` transitions

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes
- Requires Contextual Awareness: High
- Command Driven: Yes (`$incident-response` plus `#incident-update` and `#incident-response-status`)
- Diagram Support: None
- Chained Workflow: Yes (conditional phase: Phase 13 scaffolding, Phase 5 post-scaffolding)

## Best Practices

- Load `references/gotchas.md` before intake and `references/templates.md` before drafting updates or postmortems.
- Pin incident onset from monitoring or user evidence rather than the time someone first noticed the issue.
- Reassess severity whenever new evidence widens or narrows user impact, and update the timeline immediately.
- Require explicit `/code proceed` approval before applying any code or configuration mitigation.

## Potential Challenges

- Reference drift between `SKILL.md` and `references/` (`gotchas.md`, `templates.md`, `rules.md`) after workflow updates.
- Premature resolution claims before dashboards or user reports confirm sustained recovery.
- Speculation or blameful phrasing creeping into live updates and postmortems under time pressure.

## Recommended Mitigation Strategies

- Keep `references/rules.md` and `references/templates.md` synchronized with `SKILL.md` whenever steps or templates change.
- Run the Validation Checklist in `references/rules.md` before closing an incident or saving final artifacts.
- Use `$session-checkpoint` during long incidents so timeline state and completed steps survive `/clear`.

## Command Behavior

- `$incident-response`: Starts or resumes the incident response workflow — intake and context verification, severity and roles, first status update and cadence, mitigation and resolution confirmation, blameless postmortem, artifact save.
- `#incident-update`: Renders and records a status update from the current incident state. It NEVER advances the workflow, skips steps, or changes state.
- `#incident-response-status`: Reports progress only. It NEVER advances the workflow, skips steps, or changes state.

## Gotchas / Sync Notes

- Conditional chain phase: Phase 13 in the project scaffolding chain, Phase 5 in the post-scaffolding chain; event driven, runs when an incident is active or a postmortem is due.
- Covers the Incident response item in both chains' SDLC Coverage sections; on call rotation and the incident workflow from `$monitoring-observability` STEP 7 are its foundations.
- Release rollback triggers stay in `$deployment-release` STEP 6; this skill consumes them during mitigation without redefining them.
- Postmortem action items feed the next sprint via `$planning-sprint-story` in the post-scaffolding chain.
- Detailed gotchas, output templates, core rules, and the validation checklist live in `references/` (`gotchas.md`, `templates.md`, `rules.md`) and must stay in sync with `SKILL.md`.
- The sentinel line `<!-- sentinel: incident/response -->` must remain the final content line of `SKILL.md`; the orchestrator quotes it to detect truncated loads.

## Version

- Current Version: 1.1.0
- Last Updated: 2026-12-07
- Stability: Experimental

## Purpose

This metadata file describes the incident response prompt. The workflow steps are defined in `SKILL.md`, and supporting gotchas, templates, rules, and checklists live in `references/`.

## Sync / Validation Checklist

Before considering this metadata file current, verify:

- [ ] Command Behavior matches the commands in `SKILL.md`
- [ ] Gotchas / Sync Notes reflect `SKILL.md` and `references/gotchas.md`
- [ ] `references/templates.md` and `references/rules.md` stay aligned with `SKILL.md`
- [ ] Version and Last Updated are incremented after `SKILL.md` changes
- [ ] No workflow details, core rules, or validation points are duplicated here
