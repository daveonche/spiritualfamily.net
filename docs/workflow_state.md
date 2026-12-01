# Workflow State
Last updated: 2026-12-01

## Active Workflow
- Workflow: $workflows-post-scaffolding-chain (S1.13 implementation in progress)
- Command: $code-implementation S1.13 3
- Last completed: S1.13 Step 3 hops 1–2 verified — hop 1 →3.3.25 (pin b84b6e1, cached PHP 7.4 image): schema 44/44, mb4 fixed via 8a5e563 SQL, entities 88541→88554, tables 38→32; hop 2 →4.3.10 (pin 1eca8db2): 32 tables = recorded figure, migrations 52, entities →88559, zero loss; old-host delta export done: 601 files, 2 batches (manifest md5s in the step-record commit body)
- Next action: delete 9 scan-artifact plugin entities (guids 36274-36281+65293, children-first SQL), then hop 3 →5.1.12 (pin 87b34fe9, PHP_VERSION=8.2 — tag suffix, 8.2-composer2 cached), hop 4 →6.3.10 (pin 4ade0525), hop 5 →7.1.4 (restore to HEAD; 7.1.4 pin commit c202d1d01); VPS: download the 2 delta batches (dataroot_delta_export.md Step 8)
- Reload to resume: .agent/AGENTS.md docs/analysis/S1.13-story-steps.md docs/sprints/sprint_1_stories.md docs/deployment/deploy_runbook.md docs/deployment/dataroot_delta_export.md docs/tech_stack.md
