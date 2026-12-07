# Monitoring / Observability Rules

## Core Rules

### Alerting (critical)

- Alert on user-impacting conditions and SLO/error-budget burn, never internal metric thresholds alone.
- Multi-window, multi-burn-rate severity: pages for fast burn, tickets for slow burn, informational for the rest.
- Every alert links a dashboard and a runbook; an alert without a runbook is noise at 3 AM.

### Instrumentation

- Four golden signals per service; structured JSON logs with correlation IDs; one trace ID across metrics, logs, and traces.

### SLOs

- Based on measured baselines plus a small improvement margin, with computed error budgets; never vanity targets.

### Dashboards

- Investigation-first three-level hierarchy; alert-to-root-cause in under 2 minutes; prune sprawl.

### Runbooks

- 3-AM-followable: ranked likely causes, specific commands, escalation path, verification steps; linked from alert annotations.

### On-call

- Rotation with primary/secondary, acknowledgment timeout, handoff briefs, blameless post-mortems.

## Critical Rules

1. Never create an alert that requires no human action.
2. Never create an alert without a linked dashboard and runbook.
3. Never set an SLO without a measured baseline.
4. Never emit uncorrelated telemetry: the trace ID must appear across metrics, logs, and traces.
5. Never page on conditions a ticket or dashboard suffices for.

## Validation Checklist

Before declaring the stack complete, verify:

- [ ] 3–5 SLIs per service with SLO targets and error budgets
- [ ] Golden signals instrumented; logs structured with correlation IDs; trace ID spans all pillars
- [ ] Three-level dashboard hierarchy navigable from alert to root cause
- [ ] Alerts multi-burn-rate; each with severity, dashboard link, and runbook link
- [ ] Runbook per alert, 3-AM-followable
- [ ] On-call rotation, escalation timeout, handoff, and post-mortem process defined
- [ ] Chaos test executed; gaps fixed or recorded
- [ ] Operations artifacts saved (default `docs/operations/`)

## Sources

Distilled from [FerroxLabs/wayland `set-up-monitoring/SKILL.md`](https://github.com/FerroxLabs/wayland/blob/main/src/process/resources/skills-library/bodies/workflows/set-up-monitoring/SKILL.md) (Apache-2.0; its seven-step layered observability build is refactored here into one stack-agnostic workflow with repo-convention artifact paths). Always adapt instrumentation, dashboard, and alert mechanics to the project's chosen monitoring platform.
