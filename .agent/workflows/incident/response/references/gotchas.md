# Incident Response Gotchas

Load this file before starting `### [STEP 1]` of `.agent/workflows/incident/response/SKILL.md`.

- The first timestamp offered is usually when somebody noticed, not when the incident began. Pin the onset from evidence before building the timeline.
- Severity drifts: a minor issue that turns out to affect all users is a SEV1. Update the record when the classification changes.
- Correlation is not causation: a change that landed in the window is a lead, not a verdict. Verify before reverting.
- Blame slips in through phrasing. Write "the process allowed X", never a person's name.
- Never paste secrets, tokens, or credentials into timelines or postmortems. Redact log excerpts.
- Bracketed items in templates (such as `[incident-id]` and `[chosen directory]`) are placeholders. Resolve them from context, never output them literally.
- For a long incident, run `$session-checkpoint` before `/clear` or session end so the workflow position and timeline survive, then resume with `$incident-response`.
