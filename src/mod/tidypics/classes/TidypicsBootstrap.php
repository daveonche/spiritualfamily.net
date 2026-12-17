<?php

use Elgg\DefaultPluginBootstrap;

class TidypicsBootstrap extends DefaultPluginBootstrap {

	public function init() {
		// Register an ajax view that allows selection of album to upload images to
		elgg_register_ajax_view('photos/selectalbum');

		// Register an ajax view for the broken images cleanup routine
		elgg_register_ajax_view('photos/broken_images_delete_log');

		// Register an ajax view for the Galleria slideshow
		elgg_register_ajax_view('photos/galleria');

		// Register an ajax view for the River image popups
		elgg_register_ajax_view('photos/riverpopup');

		// Legacy jQuery plugin registration (plupload, imgareaselect) is
		// deferred to the functional port: elgg_define_js() was removed in
		// Elgg 6 and the replacement elgg_register_esm() requires ES modules.
	}

	public function activate() {
		// sets $version based on code
		require_once elgg_get_plugins_path() . "tidypics/version.php";

		$local_version = elgg_get_plugin_setting('version', 'tidypics');
		if ($local_version === null) {
			// set initial version for new install
			$plugin = elgg_get_plugin_from_id('tidypics');
			$plugin->setSetting('version', $version);
		}
	}
}
