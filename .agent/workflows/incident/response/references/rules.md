# Incident Response Rules

## Core Rules

### Triage

- Assign severity from impact evidence, never from alarm, and reassess as impact clarifies.
- Assign roles even when one person holds several; the IC owns the timeline.

### Communication

- Answer four questions in every update: what is happening, who is affected, what we are doing, and when the next update comes.
- Match cadence to severity; start updates before information is complete.

### Mitigation

- Check runbooks first; log any missing runbook as a postmortem action item.
- Require human approval for every change: draft in `/ask`, apply only via `/code proceed`.
- Keep the timeline current as events happen, using UTC throughout.

### Postmortem

- Keep the postmortem blameless: focus on systems and processes, not individuals.
- Use 5 whys to reach root cause; give every action item an owner, priority, and due date.

## Critical Rules

1. Never speculate in a status update; state what is known, what was done, and what happens next.
2. Never declare resolution without confirmed impact recovery and a postmortem; recovery is not resolution.
3. Never apply an incident change without human approval (`/code proceed`).
4. Never write a blameful postmortem; focus on systems and processes, not people.
5. Never record secrets or credentials in incident artifacts.
6. Never let the incident record go silent; update as you learn.

## Placeholder Convention

Bracketed items inside quoted output templates (such as `[incident-id]` or `[chosen directory]`) are placeholders to resolve from context, never literal output. Structural markers such as `[STEP n]` and `[STOP - ...]` stay verbatim.

## Validation Checklist

Before closing the incident, verify:

- [ ] Incident ID assigned; intake evidence recorded
- [ ] Severity assigned from evidence and reassessed where impact changed
- [ ] Roles assigned (IC, comms, responders), even if consolidated
- [ ] First status update posted; cadence set and followed
- [ ] Timeline current from onset through resolution, UTC timestamps
- [ ] Mitigation steps documented; all changes human approved
- [ ] Resolution confirmed on dashboards or user reports
- [ ] Blameless postmortem with 5 whys and owned, prioritized action items
- [ ] Incident artifacts saved (default `docs/incidents/<incident-id>/`)

## Sources

Distilled from [anthropics/knowledge-work-plugins `engineering/skills/incident-response/SKILL.md`](https://github.com/anthropics/knowledge-work-plugins/blob/main/engineering/skills/incident-response/SKILL.md) (four phase triage, communicate, mitigate, postmortem flow, SEV1 to SEV4 classification, and status and postmortem templates; connector sections replaced with repo native integrations for runbooks and on call artifacts from `$monitoring-observability`, human approved changes via `/ask` and `/code`, and mid incident persistence via `$session-checkpoint`). Adapt severity criteria and escalation paths to the team's actual on call availability.
