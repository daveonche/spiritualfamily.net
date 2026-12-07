# Deployment and Release Templates

Load this file when formatting checklists, context reports, audit findings, strategy tables, validation commands, or runbook files.

## Workflow state checklist

Track progress with this checklist and use it to answer `#release-status`.

```text
[ ] STEP 1: Context verified and track selected (Track A or Track B)
[ ] STEP 2: Pipeline audited, designed, or release sequence verified
[ ] STEP 3: Pipeline changes planned, implemented, and validated (or skipped if unchanged)
[ ] STEP 4: Deployment strategy selected (Track B)
[ ] STEP 5: Migration plan approved (Track B, or skipped if no schema changes)
[ ] STEP 6: Rollback triggers and logging approved (Track B)
[ ] STEP 7: Staging performance gate passed (Track B)
[ ] STEP 8: Runbook saved, execution confirmed, and handoff done
```

## Context verification output (STEP 1)

Present EXACTLY:

```text
I have found in the context:
✓ CI/CD workflows in [filenames or "No workflow files exist"]
✓ CI/CD conventions reference loaded [or "Missing: request .agent/specs/references/ci-cd-best-practices.md"]
✓ Deployment/infrastructure config in [filenames or "None needed for Track A"]
✓ Coolify conventions pack [loaded or "Not applicable (non Coolify target)"]
✓ Release scope in [filename or "Not applicable (Track A)"]
✓ Migration files in [filenames or "No schema changes in this release"]
✓ Monitoring/logging in [details or "No monitoring platform details provided"]
✓ Existing runbooks in [filenames or "No existing runbooks found"]
```

## CI/CD audit report format and checklist (STEP 2 Track A)

Report each violation as:

```text
Line X: Violates [rule] - [brief explanation]
```

Audit checklist:

- [ ] Every `uses` pinned to a full length commit SHA with a version comment
- [ ] Workflow level `permissions` explicitly set (`contents: read` baseline) with job level overrides
- [ ] Cache keys change only when cached content changes (no `github.run_id`)
- [ ] `fetch-depth: 0` used only when full history is genuinely required
- [ ] `paths-ignore`/`branches-ignore` precedence checked when debugging skipped triggers
- [ ] Flaky tests isolated and no bare `sleep` waits
- [ ] Artifact `retention-days` set where storage cost or compliance matters

## Deployment strategy guide (STEP 4 Track B)

| Situation | Strategy |
| :--- | :--- |
| Low traffic (roughly under 1,000 DAU) or small blast radius acceptable | Rolling: update instances one at a time with application level health checks |
| Moderate traffic (roughly 1,000 to 50,000 DAU) | Canary: shift a small traffic slice first, ramp to 100%, requires traffic splitting |
| High traffic (over ~50,000 DAU) or financial transactions | Blue green: instant cutover and instant switchback, requires double capacity during rollout |

For single host Coolify deployments, align strategy selection with Coolify health checks, persistent storage, Traefik routing or load balancing, and Cloudflare Tunnels from `.agent/specs/coolify/SKILL.md`.

## Pipeline edit mode gate (STEP 3)

Say EXACTLY:

```text
Ready to edit the CI/CD workflows. To proceed:
1. Enter command: /code
2. Say 'implement the pipeline plan'
```

## Pipeline validation commands (STEP 3)

Run in `/code` mode and wait for the user's `done` reply:

```bash
actionlint
```

PyYAML syntax only fallback when `actionlint` is unavailable:

```bash
python3 -c "import glob, yaml; [yaml.safe_load(open(p)) for p in glob.glob('.github/workflows/*.y*ml')]; print('YAML OK')"
```

Verify every pinned SHA against its upstream tag (one line means lightweight tag; a second `^{}` line means annotated tag, pin the `^{}` SHA; empty output means list candidates with `git --no-pager ls-remote --tags https://github.com/actions/<action>.git 'refs/tags/<major>*'`):

```bash
out=$(git --no-pager ls-remote https://github.com/actions/<action>.git 'refs/tags/<version>*'); [ -n "$out" ] && printf '%s\n' "$out" || echo "EMPTY: tag not found"
```

## Runbook directory prompt and save gate (STEP 8)

Ask:

```text
Would you like to specify a custom directory for the deployment runbook?
- If yes, please provide the path
- If no, I'll use the default: docs/deployment/
```

After receiving the choice, say EXACTLY:

```text
The deployment runbook is ready to be saved. To save the files:
1. Enter command: /code
2. Then simply say: 'save to [chosen directory]'
3. After saving, enter command: /ask
```

Runbook file set:

```text
docs/deployment/
  runbook.md                       # Full procedure: sequence, strategy, rollback steps, decision criteria
  pre-deployment-checklist.md      # Verification items before starting
  migration/migration-plan.md      # Sequence, backup verification, rollback scripts
  monitoring/rollback-criteria.md  # Quantitative triggers and thresholds
  performance/go-nogo-decision.md  # Evidence and the recorded decision
```
