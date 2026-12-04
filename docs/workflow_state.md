# Workflow State
Last updated: 2026-12-04

## Active Workflow
- Workflow: $workflows-post-scaffolding-chain (S1.13 unit-testing stage in progress; Step 2 tested)
- Command: $workflows-post-scaffolding-chain
- Last completed: S1.13 Step 2 unit tests complete: new src/tests/FreshRestoreRecordTest.php (2 tests, green; suite OK 155 tests, 1404 assertions) covering the runbook S1.13 record's Step 2 fresh-capture provenance (phpMyAdmin, 2026-11-30 dump, gzip, 2.3-era datalists) and load-replacing-local-state figures; coverage audit in the suite docblock
- Next action: run $testing-unit-test S1.13 3 for Step 3 (sequential data migration execution against the fresh local database); follow-ups carried in the dbd17e88c body (APP_CRON tokens, logs/ provisioning, coolify.md mail-path drift); delta batches at VPS ~/sfn-backups/delta wait for the cutover window
- Reload to resume: .agent/AGENTS.md docs/analysis/S1.13-story-steps.md docs/sprints/sprint_1_stories.md docs/deployment/deploy_runbook.md
