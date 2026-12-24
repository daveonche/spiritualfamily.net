<?php
/**
 * Tidypics upgrade action
 */

require_once __DIR__ . '/../../../version.php';

$local_version = elgg_get_plugin_setting('version', 'tidypics');

if ($version <= $local_version) {
	return elgg_error_response(elgg_echo('tidypics:upgrade:not_required'), REFERRER);
}

set_time_limit(0);

$base_dir = __DIR__ . '/../../../upgrades';

// taken from engine/lib/version.php
if ($handle = opendir($base_dir)) {
	$upgrades = [];

	while ($updatefile = readdir($handle)) {
		// Look for upgrades and add to upgrades list
		if (!is_dir("$base_dir/$updatefile")) {
			if (preg_match('/^([0-9]{10})\.(php)$/', $updatefile, $matches)) {
				$plugin_version = (int) $matches[1];
				if ($plugin_version > $local_version) {
					$upgrades[] = "$base_dir/$updatefile";
				}
			}
		}
	}

	// Sort and execute
	asort($upgrades);

	if (sizeof($upgrades) > 0) {
		foreach ($upgrades as $upgrade) {
			include($upgrade);
		}
	}
}

$plugin = elgg_get_plugin_from_id('tidypics');
$plugin->setSetting('version', $version);

return elgg_ok_response('', elgg_echo('tidypics:upgrade:success'), REFERRER);
