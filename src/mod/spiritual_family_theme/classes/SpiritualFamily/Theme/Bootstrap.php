<?php

declare(strict_types=1);

namespace SpiritualFamily\Theme;

use Elgg\PluginBootstrap;

/**
 * Activation entry point for the Spiritual Family Theme.
 */
class Bootstrap extends PluginBootstrap {

	/**
	 * {@inheritdoc}
	 */
	public function load(): void {
	}

	/**
	 * {@inheritdoc}
	 */
	public function boot(): void {
	}

	/**
	 * {@inheritdoc}
	 */
	public function init(): void {
		elgg_register_esm('spiritual_family_theme/theme', elgg_get_simplecache_url('spiritual_family_theme/theme.mjs'));
		elgg_import_esm('spiritual_family_theme/theme');

		elgg_extend_view('page/elements/footer', 'spiritual_family_theme/marker');
	}

	/**
	 * {@inheritdoc}
	 */
	public function ready(): void {
	}

	/**
	 * {@inheritdoc}
	 */
	public function shutdown(): void {
	}

	/**
	 * {@inheritdoc}
	 */
	public function activate(): void {
	}

	/**
	 * {@inheritdoc}
	 */
	public function deactivate(): void {
	}

	/**
	 * {@inheritdoc}
	 */
	public function upgrade(): void {
	}
}
