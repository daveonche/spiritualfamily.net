# Workflow State
Last updated: 2026-12-06

## Active Workflow
- Workflow: $workflows-post-scaffolding-chain (S1.13 unit-testing stage in progress; Step 6 done, tests written and green)
- Command: $workflows-post-scaffolding-chain
- Last completed: $testing-unit-test S1.13 6: PreUpgradeBackupRecordTest added (2 tests) pinning the S1.13 record's Step 6 backup artifact and restorability figures; guard suite green OK (146 tests, 1418 assertions); first run failed on line-wrap patterns, fixed
- Next action: run $testing-unit-test S1.13 7 for Step 7 (production deployment and synchronized database migration); follow-ups carried in the dbd17e88c body (APP_CRON tokens, logs/ provisioning, coolify.md mail-path drift); delta batches at VPS ~/sfn-backups/delta wait for the cutover window
- Reload to resume: .agent/AGENTS.md docs/analysis/S1.13-story-steps.md docs/sprints/sprint_1_stories.md docs/deployment/deploy_runbook.md
