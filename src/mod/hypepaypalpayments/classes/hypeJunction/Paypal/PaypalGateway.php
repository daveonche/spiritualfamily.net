<?php

namespace hypeJunction\Paypal;

use Elgg\Http\ResponseBuilder;
use hypeJunction\Payments\Amount;
use hypeJunction\Payments\ChargeInterface;
use hypeJunction\Payments\CreditCard;
use hypeJunction\Payments\GatewayInterface;
use hypeJunction\Payments\OrderItemInterface;
use hypeJunction\Payments\Payment;
use hypeJunction\Payments\Refund;
use hypeJunction\Payments\ShippingFee;
use hypeJunction\Payments\Tax;
use hypeJunction\Payments\TransactionInterface;
use PaypalServerSdkLib\Exceptions\ApiException;
use PaypalServerSdkLib\Exceptions\ErrorException;
use PaypalServerSdkLib\Models\Address;
use PaypalServerSdkLib\Models\AmountBreakdown;
use PaypalServerSdkLib\Models\AmountWithBreakdown;
use PaypalServerSdkLib\Models\CaptureStatus;
use PaypalServerSdkLib\Models\CheckoutPaymentIntent;
use PaypalServerSdkLib\Models\Item;
use PaypalServerSdkLib\Models\Money;
use PaypalServerSdkLib\Models\OrderApplicationContext;
use PaypalServerSdkLib\Models\OrderCaptureRequest;
use PaypalServerSdkLib\Models\OrderRequest;
use PaypalServerSdkLib\Models\OrderStatus;
use PaypalServerSdkLib\Models\PayeeBase;
use PaypalServerSdkLib\Models\PurchaseUnitRequest;
use PaypalServerSdkLib\Models\RefundRequest;
use PaypalServerSdkLib\Models\ShippingDetails;
use PaypalServerSdkLib\Models\ShippingName;

class PaypalGateway implements GatewayInterface {

	/**
	 * @var PaypalClient
	 */
	protected $client;

	/**
	 * Constructor
	 *
	 * @param PaypalClient $client Client
	 */
	public function __construct(PaypalClient $client) {
		$this->client = $client;
	}

	/**
	 * {@inheritdoc}
	 */
	public function id() {
		return 'paypal';
	}

	/**
	 * Create a new payment to be executed later
	 *
	 * @param TransactionInterface $transaction Transaction object
	 * @param array                $params      Request params
	 *
	 * @return \PaypalServerSdkLib\Models\Order|false
	 */
	public function createPayment(TransactionInterface $transaction, array $params = []) {

		$transaction->setStatus(TransactionInterface::STATUS_PAYMENT_PENDING);

		$merchant = $transaction->getMerchant();

		$amount = $transaction->getAmount();
		$total = $amount->getConvertedAmount();
		$currency = $amount->getCurrency();

		$description = $transaction->getDisplayName();
		if (!$description) {
			$description = "Payment to {$merchant->getDisplayName()}";
		}

		$payee = new PayeeBase();
		$payee->setEmailAddress($this->client->account);

		$items = [];
		$subtotal = 0;
		$shipping = 0;
		$tax = 0;

		$order = $transaction->getOrder();
		if ($order) {
			$order_items = $order->all();
			foreach ($order_items as $order_item) {
				/* @var $order_item OrderItemInterface */

				if ($order_item->sku) {
					$sku = $order_item->sku;
				} else {
					$mid = (int) $merchant->guid;
					$iid = (int) $order_item->getId();
					$sku = "$mid-$iid";
				}

				$item = new Item(
					$order_item->getTitle() . " ($sku)",
					new Money($currency, (string) $order_item->getPrice()->getConvertedAmount()),
					(string) $order_item->getQuantity()
				);
				$item->setSku($sku);

				$items[] = $item;
			}

			$subtotal = $order->getSubtotalAmount()->getAmount();
			$shipping = 0;
			$tax = 0;

			$order_charges = $order->getCharges();
			foreach ($order_charges as $order_charge) {
				/* @var $order_charge ChargeInterface */

				if ($order_charge instanceof ShippingFee) {
					$shipping += (int) $order_charge->getTotalAmount()->getConvertedAmount();
				} else if ($order_charge instanceof Tax) {
					$tax += (int) $order_charge->getTotalAmount()->getConvertedAmount();
				} else {
					$charge_id = $order_charge->getId();
					$item = new Item(
						elgg_echo("payments:charge:{$charge_id}"),
						new Money($currency, (string) $order_charge->getTotalAmount()->getConvertedAmount()),
						'1'
					);
					$item->setSku($charge_id);

					$subtotal += $order_charge->getTotalAmount()->getAmount();
					$items[] = $item;
				}
			}

			$subtotal = (new Amount($subtotal, $currency))->getConvertedAmount();
			$shipping = (new Amount($shipping, $currency))->getConvertedAmount();
			$tax = (new Amount($tax, $currency))->getConvertedAmount();

			$breakdown = new AmountBreakdown();
			$breakdown->setItemTotal(new Money($currency, (string) $subtotal));

			if ($shipping) {
				$breakdown->setShipping(new Money($currency, (string) $shipping));
			}

			if ($tax) {
				$breakdown->setTaxTotal(new Money($currency, (string) $tax));
			}

			$purchase_unit_amount = new AmountWithBreakdown($currency, (string) $total);
			$purchase_unit_amount->setBreakdown($breakdown);

			$purchase_unit = new PurchaseUnitRequest($purchase_unit_amount);
			$purchase_unit->setPayee($payee);
			$purchase_unit->setDescription($description);
			$purchase_unit->setInvoiceId($transaction->transaction_id);
			$purchase_unit->setItems($items);

			$order_shipping_address = $order->getShippingAddress();
			if ($order_shipping_address) {
				$shipping_address = new Address($order_shipping_address->country_code);
				$shipping_address->setAddressLine1($order_shipping_address->street_address);
				$shipping_address->setAddressLine2($order_shipping_address->extended_address);
				$shipping_address->setAdminArea1($order_shipping_address->region);
				$shipping_address->setAdminArea2($order_shipping_address->locality);
				$shipping_address->setPostalCode($order_shipping_address->postal_code);

				$shipping_name = new ShippingName();
				$shipping_name->setFullName($order->getCustomer()->name);

				$shipping_details = new ShippingDetails();
				$shipping_details->setName($shipping_name);
				$shipping_details->setAddress($shipping_address);

				$purchase_unit->setShipping($shipping_details);
			}
		} else {
			$purchase_unit_amount = new AmountWithBreakdown($currency, (string) $total);
			$purchase_unit = new PurchaseUnitRequest($purchase_unit_amount);
			$purchase_unit->setPayee($payee);
			$purchase_unit->setDescription($description);
			$purchase_unit->setInvoiceId($transaction->transaction_id);
		}

		$success = elgg_normalize_url(elgg_http_add_url_query_elements('payments/paypal/api/success', [
			'transaction_id' => $transaction->transaction_id,
			'forward_url' => $merchant->getURL(),
		]));

		$cancel = elgg_normalize_url(elgg_http_add_url_query_elements('payments/paypal/api/cancel', [
			'transaction_id' => $transaction->transaction_id,
			'forward_url' => $merchant->getURL(),
		]));

		$application_context = new OrderApplicationContext();
		$application_context->setBrandName($merchant->getDisplayName());
		$application_context->setReturnUrl($success);
		$application_context->setCancelUrl($cancel);
		$application_context->setLandingPage('LOGIN');
		$application_context->setUserAction('PAY_NOW');

		$order_request = new OrderRequest(CheckoutPaymentIntent::CAPTURE, [$purchase_unit]);
		$order_request->setApplicationContext($application_context);

		if (!$this->client->client) {
			elgg_register_error_message(elgg_echo('payments:paypal:api:configuration_error'));

			return false;
		}

		try {
			$response = $this->client->client->getOrdersController()->createOrder([
				'body' => $order_request,
			]);
		} catch (ApiException $ex) {
			elgg_register_error_message(elgg_echo('payments:paypal:api:connection_error'));
			elgg_log($ex->getMessage(), 'error');

			return false;
		} catch (ErrorException $ex) {
			elgg_register_error_message(elgg_echo('payments:paypal:api:configuration_error'));
			elgg_log($ex->getMessage(), 'error');

			return false;
		} catch (\Exception $ex) {
			elgg_register_error_message($ex->getMessage());
			elgg_log($ex->getMessage(), 'error');

			return false;
		}

		return $response->getResult();
	}

	/**
	 * Execute approved payment
	 *
	 * @param Transaction $transaction Transaction object
	 * @param array       $params      Request params
	 *
	 * @return ResponseBuilder
	 */
	public function pay(TransactionInterface $transaction, array $params = []) {

		$transaction->setPaymentMethod('paypal');

		$order_id = elgg_extract('paypal_order_id', $params);
		if (!$order_id) {
			$order_id = elgg_extract('paypal_payment_id', $params);
		}

		if (!$order_id) {
			$msg = elgg_echo('payments:paypal:pay:failed');

			return elgg_error_response($msg, REFERRER, ELGG_HTTP_BAD_REQUEST);
		}

		$transaction->paypal_order_id = $order_id;
		$transaction->paypal_payment_id = $order_id;

		if (!$this->client->client) {
			$msg = elgg_echo('payments:paypal:api:configuration_error');

			return elgg_error_response($msg, REFERRER, ELGG_HTTP_BAD_REQUEST);
		}

		try {
			$response = $this->client->client->getOrdersController()->captureOrder([
				'id' => $order_id,
				'body' => new OrderCaptureRequest(),
			]);
		} catch (ApiException $ex) {
			elgg_log($ex->getMessage(), 'error');

			$msg = elgg_echo('payments:paypal:api:connection_error');

			return elgg_error_response($msg, REFERRER, ELGG_HTTP_BAD_REQUEST);
		} catch (ErrorException $ex) {
			elgg_log($ex->getMessage(), 'error');

			$msg = elgg_echo('payments:paypal:api:configuration_error');

			return elgg_error_response($msg, REFERRER, ELGG_HTTP_BAD_REQUEST);
		} catch (\Exception $ex) {
			elgg_log($ex->getMessage(), 'error');

			return elgg_error_response($ex->getMessage(), REFERRER, ELGG_HTTP_INTERNAL_SERVER_ERROR);
		}

		$order = $response->getResult();

		if (!$order || $order->getStatus() == OrderStatus::VOIDED) {
			$transaction->setStatus(TransactionInterface::STATUS_FAILED);

			$msg = elgg_echo('payments:paypal:pay:failed');

			return elgg_error_response($msg, REFERRER, ELGG_HTTP_BAD_REQUEST);
		}

		// We can't say for sure what the status of the payment is
		// If funded by e-check, this API endpoint tells us that the payment is complete
		// whereas in fact the payment is pending
		// So, we are going to wait for a webhook to let us know for use
		$this->updateTransactionStatus($transaction);

		return elgg_ok_response([
			'transaction' => $transaction,
		], elgg_echo('payments:paypal:pay:pending'));
	}

	/**
	 * Cancel payment
	 * @return bool
	 */
	public function cancelPayment(TransactionInterface $transaction) {
		$transaction->setStatus(TransactionInterface::STATUS_FAILED);

		return true;
	}

	/**
	 * Update transaction status via API call
	 *
	 * @param TransactionInterface $transaction Transaction
	 *
	 * @return TransactionInterface
	 */
	public function updateTransactionStatus(TransactionInterface $transaction) {

		$order_id = $transaction->paypal_order_id ?: $transaction->paypal_payment_id;
		if (!$order_id) {
			return $transaction;
		}

		try {
			$response = $this->client->client->getOrdersController()->getOrder([
				'id' => $order_id,
			]);
			$order = $response->getResult();
		} catch (\Exception $ex) {
			elgg_log($ex->getMessage(), 'error');

			return $transaction;
		}

		if (!$order) {
			return $transaction;
		}

		$purchase_units = $order->getPurchaseUnits();
		$purchase_unit = $purchase_units ? $purchase_units[0] : null;
		$payments = $purchase_unit ? $purchase_unit->getPayments() : null;
		$captures = $payments ? $payments->getCaptures() : [];
		$capture = $captures ? $captures[0] : null;

		if ($capture && !$transaction->paypal_capture_id) {
			$transaction->paypal_capture_id = $capture->getId();
			$transaction->paypal_sale_id = $capture->getId();

			$payment_source = $order->getPaymentSource();
			if ($payment_source && $payment_source->getPaypal()) {
				$transaction->setFundingSource(new PaypalBalance());
			} else if ($payment_source && $payment_source->getCard()) {
				$card = $payment_source->getCard();
				$cc = new CreditCard();
				$cc->id = $card->getBrand() . '-' . $card->getLastDigits();
				$cc->last4 = $card->getLastDigits();
				$cc->brand = $card->getBrand();
				$cc->exp_month = '';
				$cc->exp_year = '';
				$transaction->setFundingSource($cc);
			}
		}

		if ($capture && $capture->getStatus() == CaptureStatus::COMPLETED) {
			if (!in_array($transaction->status, [
				TransactionInterface::STATUS_PAID,
				TransactionInterface::STATUS_REFUNDED,
				TransactionInterface::STATUS_PARTIALLY_REFUNDED,
				TransactionInterface::STATUS_REFUND_PENDING,
			])) {
					$capture_amount = $capture->getAmount();
					if ($capture_amount) {
						$payment = new Payment();
						$payment->setTimeCreated(time())
							->setAmount(Amount::fromString($capture_amount->getValue(), $capture_amount->getCurrencyCode()))
							->setPaymentMethod('paypal')
							->setDescription(elgg_echo('payments:payment'));
						$transaction->addPayment($payment);
					}
				}
				$transaction->setStatus(TransactionInterface::STATUS_PAID);

				$breakdown = $capture->getSellerReceivableBreakdown();
				if ($breakdown && $breakdown->getPaypalFee()) {
					$paypal_fee = $breakdown->getPaypalFee();
					$processor_fee = Amount::fromString((string) $paypal_fee->getValue(), $paypal_fee->getCurrencyCode());
					$transaction->setProcessorFee($processor_fee);
				}
			} else if ($capture && $capture->getStatus() == CaptureStatus::DECLINED) {
				$transaction->setStatus(TransactionInterface::STATUS_FAILED);
			} else {
				$transaction->setStatus(TransactionInterface::STATUS_PAYMENT_PENDING);
			}

		$refunds = $payments ? $payments->getRefunds() : [];
		if ($refunds && $capture) {
			$refund_ids = array_map(function ($payment) {
				return $payment->paypal_refund_id;
			}, $transaction->getPayments());

			$refunded_total = 0;

			foreach ($refunds as $paypal_refund) {
				$refund_amount = $paypal_refund->getAmount();
				if (!$refund_amount) {
					continue;
				}

				$refunded_total += (int) $refund_amount->getValue();

				if (in_array($paypal_refund->getId(), $refund_ids)) {
					continue;
				}

				$refund = new Refund();
				$refund->setTimeCreated(time())
					->setAmount(Amount::fromString('-' . $refund_amount->getValue(), $refund_amount->getCurrencyCode()))
					->setPaymentMethod('paypal')
					->setDescription(elgg_echo('payments:refund'));
				$refund->paypal_refund_id = $paypal_refund->getId();
				$transaction->addPayment($refund);
			}

			$capture_amount = $capture->getAmount() ? (int) $capture->getAmount()->getValue() : 0;
			if ($refunded_total > 0) {
				if ($capture_amount > 0 && $refunded_total >= $capture_amount) {
					$transaction->setStatus(TransactionInterface::STATUS_REFUNDED);
				} else {
					$transaction->setStatus(TransactionInterface::STATUS_PARTIALLY_REFUNDED);
				}
			}
		}

		return $transaction;
	}

	/**
	 * {@inheritdoc}
	 */
	public function refund(TransactionInterface $transaction) {

		$this->updateTransactionStatus($transaction);

		$capture_id = $transaction->paypal_capture_id ?: $transaction->paypal_sale_id;
		if (!$capture_id) {
			return false;
		}

		$transaction->setStatus(TransactionInterface::STATUS_REFUND_PENDING);

		if (!$this->client->client) {
			return false;
		}

		try {
			$amount = $transaction->getAmount();
			$refund_request = new RefundRequest();
			$refund_request->setAmount(new Money($amount->getCurrency(), (string) $amount->getConvertedAmount()));
			$refund_request->setInvoiceId($transaction->transaction_id);

			$this->client->client->getPaymentsController()->refundCapturedPayment([
				'captureId' => $capture_id,
				'body' => $refund_request,
			]);
		} catch (\Exception $ex) {
			elgg_log($ex->getMessage(), 'error');

			return false;
		}

		$this->updateTransactionStatus($transaction);

		return true;
	}


}
