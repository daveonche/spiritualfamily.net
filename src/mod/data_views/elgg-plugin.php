<?php

/**
 * Static plugin configuration for elgg/data_views 1.0.0.
 *
 * The upstream package ships only a legacy manifest.xml, which Elgg 7 no
 * longer reads. Without this file Elgg logs "Cannot include elgg-plugin.php"
 * whenever the plugin is listed. Keep this minimal: the legacy start.php
 * helper functions are not loaded (functional port pending).
 */
return [
	'plugin' => [
		'name' => 'Data views for web services',
		'version' => '1.0.0',
	],
];
