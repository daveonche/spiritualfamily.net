# Manual Plugin Manifest

Manual (non-Packagist) plugins provisioned for Elgg 7.1.4. Versions are recorded at install time and are exact; no entry uses a floating label.

## Provisioned

| Plugin | Source | Exact version | Elgg constraint | Location | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| sbw_campaigns | https://github.com/daveonche/sbw_campaigns | commit `834ed26598e1daed37f03f66fc51054069f9fae9` | none declared; verified on Elgg 7.1.4 | `src/mod/sbw_campaigns` | Provisioned; functional port pending (payments, countries, payments_paypal_api approved; provisioning pending) |
| videos | https://github.com/daveonche/videos | commit `0dde1d3e050a33b2631906b78a5f611125cbfa85` | none declared; verified on Elgg 7.1.4 | `src/mod/videos` | Provisioned; Elgg 7 port complete (all legacy functionality carried over) |
| tidypics | https://github.com/daveonche/tidypics (fork of https://github.com/iionly/tidypics), default branch `master`, commit `c59a5a09623f24750e7136d90603fbbb180dbaac` | `5.0.2` | conflicts with `elgg/elgg <5.0`; compatible with Elgg 7.1.4 | `src/mod/tidypics` | Provisioned; Elgg 7 port in progress (watermark path ported; upload access fix applied; image and batch edit forms have access field) |
| hypepayments | https://github.com/daveonche/Elgg3-hypePayments | commit `07456c195080dc3d585952fa98f16085f3de9ec2` | declares `elgg/elgg ~7.0.0` (advisory; manual install) | `src/mod/hypepayments` | Provisioned; Active |
| hypecountries | https://github.com/daveonche/Elgg3-hypeCountries | commit `ad19aa2929b1be161c60db5e1c77e71b1a0acc11` | declares Elgg 3.0 (advisory; manual install) | `src/mod/hypecountries` | Provisioned; Active; country flag SVGs missing (tracked, see porting notes) |
| hypepaypalpayments | https://github.com/daveonche/Elgg3-hypePaypalPayments | commit `318881abfc34f69b56529f571ea9c15cb3ef88d7` | none declared; verified on Elgg 7.1.4 | `src/mod/hypepaypalpayments` | Provisioned; Active |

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
- `tidypics` gallery page fatal fixed in fork commit `f00058b66e96c6365beb9f0a3d0090ee829b7181`: `elgg_require_js()` (removed in Elgg 6.0) replaced with `elgg_import_esm()`; the ten `views/default/js/tidypics/*.js` views converted to `.mjs` ES modules (AMD `define`/`require` wrappers replaced with ESM imports, implicit globals declared, colorbox/imgareaselect/plupload imported relatively from simplecache, `tidypics-jquery-ui/*` replaced by core `jquery-ui`).
- `tidypics` site-wide HTTP 500 fixed in fork commit `048c0cc`: `TidypicsImage::delete()` and `TidypicsAlbum::delete()` signatures aligned with Elgg 7 `ElggFile::delete(bool $recursive = true, ?bool $persistent = null): bool` (the class-declaration fatal fired on every request), and `actions/photos/image/untag.php` line 19 missing closing parenthesis fixed.
- `tidypics` photos page console error fixed in fork commit `7a09151`: an earlier edit replaced the `galleria.mjs` header comment's closing `*/`, so the comment swallowed both import lines and `win` was undefined; the comment was closed, `import $ from 'jquery'` and `import win from './tidypics_windows.mjs'` restored, and `slideshow.mjs` switched to `import Galleria from './galleria.mjs'` (bare `js/tidypics/*` specifiers are not in the import map). The dead small-screen site menu icon was the same error aborting `elgg.mjs`; both cleared after a hard reload past the stale simplecache URL.
- `tidypics` `classes/TidypicsWatermark.php` called the removed `elgg_trigger_plugin_hook` at 3 callsites; fixed in fork commit `5f59ff31e14345e5f631d62cde247ee1dfd8933b` by switching to `elgg_trigger_event_results` and replacing `elgg_get_plugins_path()` with `__DIR__`-relative paths.
- `tidypics` upload access fix in fork commit `5f59ff31e14345e5f631d62cde247ee1dfd8933b`: `TidypicsTidypics::tp_get_valid_access_id()` queried the `friends_collection` ACL subtype, but Elgg 7 core registers a user's friends ACL with subtype `friends` (`mod/friends/classes/Elgg/Friends/Access.php`), so the lookup returned nothing and fell back to `ACCESS_PRIVATE`; it now queries `friends`. `TidypicsImage::OrientationCorrection()` and `checkUploadErrors()` defaulted missing `getimagesize()` keys (`bits` to 8, `channels` to 3) to stop the "Undefined array key channels" warning. The same commit also carries the Eloquent path-constant, `Imagick::destroy()` to `clear()`, and upload form/JS Elgg 7 fixes.
- `tidypics` image edit form fixed in fork commit `d9cd65e4d1f626462a8be55a86f18cb15de4cc91`: `views/default/forms/photos/image/save.php` rendered no access field (unlike the album form) and `actions/photos/image/save.php` never read `access_id`. The access dropdown was added and the input is applied through `TidypicsTidypics::tp_get_valid_access_id()` before saving.
- `tidypics` batch upload edit form fixed in fork commit `c59a5a09623f24750e7136d90603fbbb180dbaac`: after upload, `uploading.mjs` redirects to `photos/edit/<batch_guid>`, which renders `views/default/forms/photos/batch/edit/image.php` (title, caption, tags only). `views/default/forms/photos/batch/edit.php` had no access field and `actions/photos/batch/edit.php` never read `access_id`, so new uploads silently inherited the album access level. The access dropdown (defaulting to the batch, then album, `access_id`) was added and applied to every image in the batch through `TidypicsTidypics::tp_get_valid_access_id()`.
- `tidypics` UI restyled for the Spiritual Family Theme without editing the fork: the plugin registers its stylesheet on the removed `css/elgg` view (Elgg 7 core ships `elgg.css`), so `photos/css` never loaded. The theme now provides `spiritual_family_theme/tidypics.css`, extended onto `elgg.css` (and `admin.css`) in `src/mod/spiritual_family_theme/elgg-plugin.php`. It styles the gallery grids (`tidypics-gallery`, `tidypics-gallery-widget`), album/image module cards, image navigation and full view, album sort/selector, and the Galleria slideshow with the theme's design tokens (`--sft-*`), including the design artifact's Baseline fallbacks (native masonry behind `@supports`, motion inside `prefers-reduced-motion: no-preference`). Verified on `/photos/all` (HTTP 200, CSS bundled and served).
- None of the three provisioned plugins appears on the permanently dropped list in `docs/tech_stack.md`.
- `payments_wire` is excluded from provisioning per user decision (no longer needed). `sbw_campaigns` still declares it in `manifest.xml`, but Elgg 7 discovers plugins only via `elgg-plugin.php` and does not enforce legacy manifest requirements, so the exclusion does not block activation; it only removes wire-transfer payment processing.
- `hypecountries` and `hypepaypalpayments` shipped `start.php` bootstraps, which Elgg 7 rejects at activation (`ElggPlugin:StartFound`). Both were quarantined as `start.php.legacy` and their registrations ported into `elgg-plugin.php` in fork commits `7d860fe` and `318881a`: the countries theme-sandbox view extension; the paypal gateway registration and `elgg_define_js` replacement (now `elgg_register_external_file` in a `Bootstrap` class), `elgg.data`/`page` and `register`/`menu:page` events, CSS view extension, `PageMenu`/`SetJsData` ported from removed `Elgg\Hook` to `Elgg\Event`, and `DI\object` replaced with `DI\create`. The countries `elgg-services.php` `DI\object` call was fixed separately in fork commit `ad19aa2` after activation aborted with `Call to undefined function DI\object()`.
- `hypecountries` declares `npm-asset/svg-country-flags: ^1.2` and maps the `countries/` views to `vendor/npm-asset/svg-country-flags/svg/`. A manual install does not provide that Composer asset, so view registration logs `RecursiveDirectoryIterator::__construct(...): Failed to open directory` and country flag icons are missing. Tracked until the SVGs are vendored into the fork and the view path points at a plugin-local directory.

## Discovery verification

`elgg-cli plugins:list --refresh` lists all six provisioned plugins:

| ID | Plugin | Version | Status |
| :--- | :--- | :--- | :--- |
| 1089 | sbw_campaigns | 0.0.0 | Active |
| 90 | tidypics | 5.0.2 | Active |
| 163 | videos | 2.3 | Active |
| 97373 | hypepayments | 6.0.0 | Active |
| 97372 | hypecountries | 0.1 | Active |
| 97374 | hypepaypalpayments | 0.1 | Active |
