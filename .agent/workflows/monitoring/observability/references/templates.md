# Monitoring / Observability Templates

Resolve every bracketed placeholder from context before outputting any
template.

## Context Verification

```text
I have found in the context:
✓ Services in [details]
✓ Performance expectations in [details or "No baseline — first deployment"]
✓ Monitoring platform in [details or "No platform chosen yet"]
✓ Existing observability in [details or "None found"]
✓ On-call availability in [details]

## Operations Artifacts

```text
docs/operations/
  slo-definitions.md          # SLIs, SLOs, error budgets per service
  runbooks/<alert-name>.md    # One runbook per alert, linked from alert annotations
  on-call.md                  # Rotation, escalation, handoff
```
