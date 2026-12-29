<?php

namespace hypeJunction\Paypal;

use Elgg\Event;
use hypeJunction\Payments\Transaction;

class DigestPaymentWebhook {

	/**
	 * Digest payment webhook and update transaction status
	 *
	 * @param Event $event Event
	 *
	 * @return Transaction|null
	 */
	public function __invoke(Event $event) {
		return elgg_call(ELGG_IGNORE_ACCESS | ELGG_SHOW_DISABLED_ENTITIES, function () use ($event) {
			$data = $event->getParam('data');
			if (!$data) {
				return null;
			}

			$order_id = $data->resource->supplementary_data->related_ids->order_id ?? null;
			if (!$order_id) {
				$order_id = $data->resource->id ?? null;
			}

			$transaction = null;
			if ($order_id) {
				foreach (['paypal_order_id', 'paypal_payment_id'] as $name) {
					$entities = elgg_get_entities([
						'type' => 'object',
						'subtype' => Transaction::SUBTYPE,
						'metadata_name_value_pairs' => [
							['name' => $name, 'value' => $order_id],
						],
						'limit' => 1,
					]);
					if ($entities) {
						$transaction = $entities[0];
						break;
					}
				}
			}

			if (!$transaction && !empty($data->resource->invoice_number)) {
				$transaction = Transaction::getFromId($data->resource->invoice_number);
			}

			if (!$transaction) {
				return null;
			}

			$gateway = elgg()->{'payments.gateways.paypal'};
			/* @var $gateway \hypeJunction\Paypal\PaypalGateway */

			$gateway->updateTransactionStatus($transaction);

			return $transaction;
		});
	}
}
