# Manual Plugin Manifest

Manual (non-Packagist) plugins provisioned for Elgg 7.1.4. Versions are recorded at install time and are exact; no entry uses a floating label.

## Provisioned

| Plugin | Source | Exact version | Elgg constraint | Location | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| sbw_campaigns | https://github.com/daveonche/sbw_campaigns | commit `834ed26598e1daed37f03f66fc51054069f9fae9` | none declared; verified on Elgg 7.1.4 | `src/mod/sbw_campaigns` | Provisioned; functional port pending (payments, countries, payments_paypal_api approved; provisioning pending) |
| videos | https://github.com/daveonche/videos | commit `0dde1d3e050a33b2631906b78a5f611125cbfa85` | none declared; verified on Elgg 7.1.4 | `src/mod/videos` | Provisioned; Elgg 7 port complete (all legacy functionality carried over) |
| tidypics | https://github.com/daveonche/tidypics (fork of https://github.com/iionly/tidypics) | `5.0.2` (commit `2cd2b1dd1fe5867bf10bac92ff98d1316fa98f2e`) | conflicts with `elgg/elgg <5.0`; compatible with Elgg 7.1.4 | `src/mod/tidypics` | Provisioned; functional port pending (gallery page fatal: removed `elgg_require_js()`; watermark path calls removed `elgg_trigger_plugin_hook`) |
| payments | https://github.com/daveonche/Elgg3-hypePayments | commit `07456c195080dc3d585952fa98f16085f3de9ec2` | declares `elgg/elgg ~7.0.0` (advisory; manual install) | `src/mod/payments` | Approved; provisioning pending |
| countries | https://github.com/daveonche/Elgg3-hypeCountries | commit `ffee06d9413711f2749f1d8f3c587b89470bc192` | declares Elgg 3.0 (advisory; manual install) | `src/mod/countries` | Approved; provisioning pending |
| payments_paypal_api | https://github.com/daveonche/Elgg3-hypePaypalPayments | commit `676b9e185580835246404bca7126b1b168b3fe16` | none declared; verified on Elgg 7.1.4 | `src/mod/payments_paypal_api` | Approved; provisioning pending (port `elgg_trigger_plugin_hook` at `classes/hypeJunction/Paypal/DigestWebhook.php:84`) |

## Deferred

| Plugin | Requirement | Status |
| :--- | :--- | :--- |
| faq | CMF-10 | Deferred to a later sprint |
| views_counter | CF-13 | Deferred to a later sprint |
| captcha | PS-4 | Deferred to a later sprint |

## Porting notes

- `sbw_campaigns` and `videos` shipped legacy `manifest.xml` + `start.php` bootstraps. Elgg 7 discovers plugins only via `elgg-plugin.php` (`ElggPlugin::STATIC_CONFIG_FILENAME`), so each received a minimal `elgg-plugin.php`. The legacy bootstraps are quarantined as `start.php.legacy` because they call APIs removed in Elgg 3-5 (`elgg_register_page_handler`, `elgg_register_plugin_hook_handler`, `elgg_instanceof`, `gatekeeper`, `forward`, `register_error`, `elgg_register_library`, `elgg_register_entity_type`, `add_group_tool_option`, `file_register_toggle`).
- `videos` received its Elgg 7 port in fork commit `7f817bc79b254abc57874309416e82e856028b95`: language files return arrays instead of calling the removed `add_translation()`; removed APIs (`gatekeeper`, `register_error`, `system_message`, `forward`, `elgg_instanceof`, `add_to_river`, `elgg_load_library`, `string_to_tag_array`) replaced; entity class, actions, routes, site and owner-block menus, widget and group tool registered in `elgg-plugin.php`; resource views added with the edit and view guards moved into them; page listings use `elgg_list_entities`.
- `videos` widget definition fixed in fork commit `eb84f9c5bd6e1d1ea359e5b1dc9d3b30c9caae52`: Elgg 7 `WidgetDefinition` requires the `id` key, and `name` aborted activation with `ERROR: "id" missing for Elgg\WidgetDefinition`.
- `videos` menu handlers fixed in fork commit `598411a0cd2f1819def5eb9524fe4b661bf0c1d1`: Elgg 7 registers menu handlers as `Class::method` callable strings (a class-name key with a method array logs `Handler: ... is not callable`), and `register`/`menu:*` handlers return `Elgg\Menu\MenuItems`, not `array`.
- `videos` remaining legacy functionality ported in fork commit `0dde1d3e050a33b2631906b78a5f611125cbfa85`: youtube and popular pages, sidebar search extension (with the `search_contexts` condition restored inside the view), CSS extension, notification event with a `NotificationHandler` replacing the `notify:entity:message` hook, auto-embed view filter on `output/longtext` and `output/plaintext`, and the admin feature-toggle entity menu. `elgg_pop_breadcrumb` (removed in 5.0, no replacement) was dropped because the resource-view port never pushes the page-handler breadcrumb it undid.
- `sbw_campaigns` declares version `0.0.0` in both its legacy `manifest.xml` (`<version type="dist">0.0.0</version>`) and its Elgg 7 `elgg-plugin.php` (`'version' => '0.0.0'`); the plugin was never released with a real version upstream (no tags, no composer version), so `0.0.0` is the actual declared value.
- `tidypics` 5.0.2 targets Elgg 5.x. Its `views/json/resources/tidypics/lists/siteimagesgroup.php` had a missing semicolon (parse error), fixed during provisioning.
- `tidypics` `classes/TidypicsBootstrap.php` called the removed `elgg_define_js()` (removed in Elgg 6.0); fixed in fork commit `2cd2b1dd1fe5867bf10bac92ff98d1316fa98f2e` by deferring the legacy jQuery registration to the functional port (the replacement `elgg_register_esm()` requires ES modules).
- `tidypics` `classes/TidypicsWatermark.php` calls the removed `elgg_trigger_plugin_hook` at 3 callsites; the watermark path is non-functional until ported.
- None of the three provisioned plugins appears on the permanently dropped list in `docs/tech_stack.md`.
- `payments_wire` is excluded from provisioning per user decision (no longer needed). `sbw_campaigns` still declares it in `manifest.xml`, but Elgg 7 discovers plugins only via `elgg-plugin.php` and does not enforce legacy manifest requirements, so the exclusion does not block activation; it only removes wire-transfer payment processing.

## Discovery verification

`elgg-cli plugins:list --refresh` lists all three provisioned plugins:

| ID | Plugin | Version | Status |
| :--- | :--- | :--- | :--- |
| 1089 | sbw_campaigns | 0.0.0 | Active |
| 90 | tidypics | 5.0.2 | Active |
| 163 | videos | 2.3 | Active |
