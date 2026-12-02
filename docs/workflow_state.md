# Workflow State
Last updated: 2026-12-02

## Active Workflow
- Workflow: $workflows-post-scaffolding-chain (S1.13 implementation in progress)
- Command: $code-implementation S1.13 7
- Last completed: S1.13 Step 7: deploy+migration done (import 4m26s, 31=31 tables, URL/email fixes, build 20261202T011644, site+cron verified); step 13 email N — Elgg 7 symfony mailer bypasses mail()/msmtp (sendmail-bin, no MTA, silent non-delivery); fixes on main: dbd17e88c+6fc5c9ea5 (SMTP-direct DSN, settings re-adopted from 7.1.4 example, ini dedup; MailHog proof green); production redeploy pending
- Next action: Fast-forward production to 6fc5c9ea5 (git push origin main:production), Coolify Deploy, post-rebuild probes (0 already-loaded warnings, emailer override baked, extension= count 0), re-trigger lost-password email (step 13 re-verify via SMTP-direct); on delivery close Step 7 (Run log row + closing commit; follow-ups in the dbd17e88c body: APP_CRON tokens, logs/ provisioning, coolify.md mail-path drift); delta batches at VPS ~/sfn-backups/delta wait for the cutover window
- Reload to resume: .agent/AGENTS.md docs/analysis/S1.13-story-steps.md docs/sprints/sprint_1_stories.md docs/deployment/deploy_runbook.md docs/tech_stack.md
