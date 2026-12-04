# Workflow State
Last updated: 2026-12-04

## Active Workflow
- Workflow: $workflows-post-scaffolding-chain (S1.13 unit-testing stage in progress; Step 1 tested)
- Command: $workflows-post-scaffolding-chain
- Last completed: S1.13 Step 1 unit tests complete: new src/tests/BaselineUpgradeTargetPinTest.php (4 tests, 38 assertions, green) covering the S1.13 resolution record pair/provenance, runtime requirement + satisfaction re-derivation, S1.12 supersession marker + distinctness, tech-stack alignment; coverage audit recorded in the suite docblock
- Next action: run $testing-unit-test S1.13 2 for Step 2 (fresh production database capture and local restoration); follow-ups carried in the dbd17e88c body (APP_CRON tokens, logs/ provisioning, coolify.md mail-path drift); delta batches at VPS ~/sfn-backups/delta wait for the cutover window
- Reload to resume: .agent/AGENTS.md docs/analysis/S1.13-story-steps.md docs/sprints/sprint_1_stories.md docs/deployment/deploy_runbook.md docs/tech_stack.md
