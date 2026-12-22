# Workflow State
Last updated: 2026-12-22

## Active Workflow
- Workflow: $workflows-post-scaffolding-chain (S1.17 implementation in progress at step 1)
- Command: $workflows-post-scaffolding-chain
- Last completed: S1.17 step 1: replaced removed Elgg 2-6 APIs in sbw_campaigns (elgg_*_entities_from_metadata, legacy access collection functions, notify_user, 4-arg elgg_send_email, order_by_metadata) and converted sbw_campaigns/elgg-plugin.php events to the Elgg 7 map shape (fixes the ElggPlugin.php:1088 foreach warning); guard suite OK (180 tests, 1725 assertions); /campaigns, /campaigns/all, /campaigns/view/70848 all return 200; no new ElggPlugin warning after 16:38:06 UTC.
- Next: S1.17 step 2 (image watermark path) via #implement-step S1.17 2
- Reload to resume: docs/analysis/S1.17-story-steps.md src/mod/sbw_campaigns/classes/SBW/Campaigns/Campaign.php
