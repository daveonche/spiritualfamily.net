# Manual Plugin Manifest

Manual (non-Packagist) plugins provisioned for Elgg 7.1.4. Versions are recorded at install time and are exact; no entry uses a floating label.

## Provisioned

| Plugin | Source | Exact version | Location | Status |
| :--- | :--- | :--- | :--- | :--- |
| sbw_campaigns | https://github.com/daveonche/sbw_campaigns | commit `04a36ee9299cc0eb41fafe40c1cf875d4e98405f` | `src/mod/sbw_campaigns` | Provisioned; functional port pending (requires `payments` and `countries`, not provisioned) |
| videos | https://github.com/daveonche/videos | commit `eb954236c079acb85f3b03f208397c4742f40cb1` | `src/mod/videos` | Provisioned; functional port pending |
| tidypics | https://github.com/iionly/tidypics | `5.0.2` (commit `f4d2623be7ffff5cac01f18539a09e59df99c8d6`) | `src/mod/tidypics` | Provisioned; functional port pending (watermark path calls removed `elgg_trigger_plugin_hook`) |

## Deferred

| Plugin | Requirement | Status |
| :--- | :--- | :--- |
| faq | CMF-10 | Deferred to a later sprint |
| views_counter | CF-13 | Deferred to a later sprint |
| captcha | PS-4 | Deferred to a later sprint |

## Porting notes

- `sbw_campaigns` and `videos` shipped legacy `manifest.xml` + `start.php` bootstraps. Elgg 7 discovers plugins only via `elgg-plugin.php` (`ElggPlugin::STATIC_CONFIG_FILENAME`), so each received a minimal `elgg-plugin.php`. The legacy bootstraps are quarantined as `start.php.legacy` because they call APIs removed in Elgg 3-5 (`elgg_register_page_handler`, `elgg_register_plugin_hook_handler`, `elgg_instanceof`, `gatekeeper`, `forward`, `register_error`, `elgg_register_library`, `elgg_register_entity_type`, `add_group_tool_option`, `file_register_toggle`).
- `tidypics` 5.0.2 targets Elgg 5.x. Its `views/json/resources/tidypics/lists/siteimagesgroup.php` had a missing semicolon (parse error), fixed during provisioning.
- `tidypics` `classes/TidypicsBootstrap.php` calls the removed `elgg_define_js()` (removed in Elgg 6.0); booting the active plugin will fatal until the JS registration is ported to `elgg_register_esm()` or removed.
- `tidypics` `classes/TidypicsWatermark.php` calls the removed `elgg_trigger_plugin_hook` at 3 callsites; the watermark path is non-functional until ported.
- None of the three provisioned plugins appears on the permanently dropped list in `docs/tech_stack.md`.

## Discovery verification

`elgg-cli plugins:list --refresh` lists all three provisioned plugins:

| ID | Plugin | Version | Status |
| :--- | :--- | :--- | :--- |
| 1089 | sbw_campaigns | 0.0.0 | Inactive |
| 90 | tidypics | 5.0.2 | Inactive |
| 163 | videos | 2.3 | Inactive |
