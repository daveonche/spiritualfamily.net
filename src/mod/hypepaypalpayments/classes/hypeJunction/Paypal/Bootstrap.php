<?php

namespace hypeJunction\Paypal;

use Elgg\DefaultPluginBootstrap;

/**
 * Bootstraps the PayPal payments gateway
 *
 * Replaces the legacy start.php bootstrap (quarantined as start.php.legacy).
 */
class Bootstrap extends DefaultPluginBootstrap {

	/**
	 * {@inheritdoc}
	 */
	public function load(): void {
		$autoloader = dirname(__DIR__, 3) . '/autoloader.php';
		if (file_exists($autoloader)) {
			require_once $autoloader;
		}
	}

	/**
	 * {@inheritdoc}
	 */
	public function init(): void {
		elgg()->payments->registerGateway(elgg()->{'payments.gateways.paypal'});

		elgg_register_external_file('js', 'paypal', 'https://www.paypalobjects.com/api/checkout.js');
	}
}
