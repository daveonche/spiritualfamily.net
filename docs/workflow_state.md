# Workflow State
Last updated: 2026-12-02

## Active Workflow
- Workflow: $workflows-post-scaffolding-chain (S1.13 implementation complete; unit-testing stage next)
- Command: $workflows-post-scaffolding-chain
- Last completed: S1.13 Step 8 closed: S1.13 record added to deploy_runbook.md (fresh restore, five hops, incidents/resolutions, Steps 4-7 verification, path complete REQ-FR-PU-5) + stale refs fixed (topology 7.1.4, image pin 8.5.13-composer2, checklist PHP 8.5.13); guard suite OK 149/1351; guided verification Y/Y
- Next action: run the post-scaffolding chain's unit-testing stage for S1.13 (per the S1.12 precedent, check unit-test step applicability first); follow-ups carried in the dbd17e88c body (APP_CRON tokens, logs/ provisioning, coolify.md mail-path drift); delta batches at VPS ~/sfn-backups/delta wait for the cutover window
- Reload to resume: .agent/AGENTS.md docs/analysis/S1.13-story-steps.md docs/sprints/sprint_1_stories.md docs/deployment/deploy_runbook.md docs/tech_stack.md
