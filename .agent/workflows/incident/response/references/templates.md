# Incident Response Templates

Resolve every bracketed placeholder (such as `[incident-id]` or `[Title]`) from context before outputting any template.

## Progress Checklist

```text
[ ] STEP 1: Incident intake and context verified
[ ] STEP 2: Severity and roles assigned
[ ] STEP 3: First status update posted and cadence set
[ ] STEP 4: Mitigation documented and resolution confirmed
[ ] STEP 5: Postmortem drafted and approved
[ ] STEP 6: Incident artifacts saved
```

## Artifact Directory Layout

```text
docs/incidents/<incident-id>/
  timeline.md        # Timestamped events, kept current from detection through resolution
  status-updates.md  # All posted status updates, newest first
  postmortem.md      # Blameless postmortem with 5 whys and owned action items
```

## Status Update Template

```markdown
## Incident Update: [Title]

**Severity:** SEV[1-4] | **Status:** Investigating | Identified | Mitigating | Monitoring | Resolved
**Incident:** [incident-id] | **Last Updated:** [Timestamp, UTC]

### Current Status

[What we know now]

### Actions Taken

- [Action 1]

### Next Steps

- [What is happening next and ETA]

### Timeline

| Time (UTC) | Event |
| :--- | :--- |
| [HH:MM] | [Event] |
```

## Postmortem Template

```markdown
## Postmortem: [Incident Title]

**Incident:** [incident-id] | **Date:** [Date] | **Duration:** [X hours] | **Severity:** SEV[X]
**Authors:** [Names] | **Status:** Draft

### Summary

[2 to 3 sentence plain language summary]

### Impact

- [Users and systems affected]
- [Duration of impact]
- [Business impact if quantifiable]

### Timeline

| Time (UTC) | Event |
| :--- | :--- |
| [HH:MM] | [Event] |

### Root Cause

[What caused the incident]

### 5 Whys

1. Why did [symptom]? [Because...]
2. Why did [cause 1]? [Because...]
3. Why did [cause 2]? [Because...]
4. Why did [cause 3]? [Because...]
5. Why did [cause 4]? [Root cause]

### What Went Well

- [Things that worked]

### What Went Poorly

- [Things that did not work]

### Action Items

| Action | Owner | Priority | Due Date |
| :--- | :--- | :--- | :--- |
| [Action] | [Person] | P0/P1/P2 | [Date] |

### Lessons Learned

[Key takeaways for the team]
```
