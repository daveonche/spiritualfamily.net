<?php

namespace hypeJunction\Paypal;

use Elgg\Event;
use hypeJunction\Payments\Transaction;

class RefundTransaction {

	/**
	 * Initiate a refund
	 *
	 * @param Event $event Event
	 * @return bool|null
	 */
	public function __invoke(Event $event) {
		if ($event->getValue()) {
			// Transaction already refunded
			return null;
		}

		$transaction = $event->getParam('entity');
		if (!$transaction instanceof Transaction) {
			return null;
		}

		if ($transaction->payment_method == 'paypal') {
			$gateway = elgg()->{'payments.gateways.paypal'};
			/* @var $gateway \hypeJunction\Paypal\PaypalGateway */

			return $gateway->refund($transaction);
		}
	}
}
