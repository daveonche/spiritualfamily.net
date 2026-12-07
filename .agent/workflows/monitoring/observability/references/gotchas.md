# Monitoring / Observability Gotchas

Load this file before starting `### [STEP 1]` of `.agent/workflows/monitoring/observability/SKILL.md`.

- Alert fatigue trains the team to ignore everything; prune noisy alerts ruthlessly and raise thresholds from observed baselines, not theoretical values.
- Dashboard sprawl: twenty dashboards nobody uses are worse than three everyone uses.
- Vanity SLOs set teams up to fail; start from what you actually measure.
- Collecting metrics is easy; deciding what to alert on is hard.
- First deployment: no production baselines exist — use staging data as a proxy and recalibrate after 48–72 hours.
- Bracketed items in templates (e.g., `<alert-name>`, `[chosen directory]`) are placeholders — resolve them from context, never output them literally.
