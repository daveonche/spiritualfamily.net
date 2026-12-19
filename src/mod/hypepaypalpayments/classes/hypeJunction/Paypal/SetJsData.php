<?php

namespace hypeJunction\Paypal;

use Elgg\Event;

/**
 * Javascript config handler
 */
class SetJsData {

	/**
	 * Define paypal publishable key
	 *
	 * @param \Elgg\Event $event 'elgg.data', 'page'
	 *
	 * @return array
	 */
	public function __invoke(Event $event): array {
		$value = $event->getValue();

		$svc = elgg()->paypal;
		/* @var $svc \hypeJunction\Paypal\PaypalClient */

		$value['paypal_env'] = $svc->environment;
		$value['paypal_client'] = [
			$svc->environment => $svc->client_id
		];

		return $value;
	}
}
