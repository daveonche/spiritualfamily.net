<?php

namespace hypeJunction\Paypal;

use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use PaypalServerSdkLib\Authentication\ClientCredentialsAuthCredentialsBuilder;
use PaypalServerSdkLib\Environment;
use PaypalServerSdkLib\Logging\LoggingConfigurationBuilder;
use PaypalServerSdkLib\PaypalServerSdkClient;
use PaypalServerSdkLib\PaypalServerSdkClientBuilder;

/**
 * PayPal client wrapper for paypal/paypal-server-sdk
 */
class PaypalClient {

	/**
	 * @var string
	 */
	public $environment;

	/**
	 * @var string
	 */
	public $account;

	/**
	 * @var string
	 */
	public $client_id;

	/**
	 * @var string
	 */
	public $secret;

	/**
	 * @var string
	 */
	public $webhook_id;

	/**
	 * @var PaypalServerSdkClient
	 */
	public $client;

	/**
	 * Read a plugin setting from this plugin, falling back to the legacy
	 * Elgg 2.x plugin entity (payments_paypal_api) and legacy setting names.
	 *
	 * @param string      $name     Setting name
	 * @param string|null $fallback Legacy setting name to try
	 *
	 * @return mixed
	 */
	protected function getSetting($name, $fallback = null) {
		$value = elgg_get_plugin_setting($name, 'hypepaypalpayments');
		if ($value === null || $value === '') {
			$value = elgg_call(ELGG_IGNORE_ACCESS | ELGG_SHOW_DISABLED_ENTITIES, function () use ($name) {
				$legacy = _elgg_services()->plugins->get('payments_paypal_api');
				if ($legacy instanceof \ElggPlugin) {
					return $legacy->getMetadata($name);
				}

				return null;
			});
		}

		if (($value === null || $value === '') && $fallback) {
			$value = $this->getSetting($fallback);
		}

		return $value;
	}

	/**
	 * Configure the client
	 */
	public function setup() {

		$this->environment = elgg_get_config('paypal_environment');
		if (!$this->environment) {
			$this->environment = elgg_get_plugin_setting('environment', 'hypepayments');
		}
		if ($this->environment !== 'production') {
			$this->environment = 'sandbox';
		}

		switch ($this->environment) {
			default :
				$this->account = $this->getSetting('sandbox_account', 'paypal_email');
				$this->client_id = $this->getSetting('sandbox_client_id');
				$this->secret = $this->getSetting('sandbox_secret', 'sandbox_client_secret');
				$this->webhook_id = $this->getSetting('sandbox_webhook_id', 'webhook:sandbox');
				break;

			case 'production' :
				$this->account = $this->getSetting('production_account', 'paypal_email');
				$this->client_id = $this->getSetting('production_client_id', 'live_client_id');
				$this->secret = $this->getSetting('production_secret', 'live_client_secret');
				$this->webhook_id = $this->getSetting('production_webhook_id', 'webhook:production');
				break;
		}

		$log_dir = elgg_get_config('dataroot') . 'paypal';
		if (!is_dir($log_dir)) {
			mkdir($log_dir, 0755, true);
		}

		$logger = new Logger('paypal');
		$logger->pushHandler(new StreamHandler($log_dir . "/{$this->environment}.log", Logger::DEBUG));

		if (!$this->client_id || !$this->secret) {
			elgg_log("PayPal API credentials are not configured for {$this->environment}", 'error');

			return;
		}

		$env = $this->environment === 'production' ? Environment::PRODUCTION : Environment::SANDBOX;

		$this->client = PaypalServerSdkClientBuilder::init()
			->environment($env)
			->clientCredentialsAuthCredentials(ClientCredentialsAuthCredentialsBuilder::init($this->client_id, $this->secret))
			->loggingConfiguration(LoggingConfigurationBuilder::init()->logger($logger)->level('debug'))
			->build();
	}
}
