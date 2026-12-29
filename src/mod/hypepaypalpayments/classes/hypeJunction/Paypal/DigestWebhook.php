<?php

namespace hypeJunction\Paypal;

use Elgg\Http\Client;
use Elgg\Http\ResponseBuilder;
use Elgg\Request;

class DigestWebhook {

	/**
	 * Digest paypal webhook
	 *
	 * @param Request $request Request
	 *
	 * @return ResponseBuilder
	 */
	public function __invoke(Request $request) {

		elgg_set_viewtype('json');

		$paypal = elgg()->paypal;
		/* @var $paypal PaypalClient */

		$http_request = $request->getHttpRequest();

		$payload = $http_request->getContent();
		$headers = $http_request->headers;

		$data = json_decode($payload);
		if (!$data || empty($data->event_type)) {
			return elgg_error_response(elgg_echo('payments:paypal:api:connection_error'), REFERRER, ELGG_HTTP_BAD_REQUEST);
		}

		try {
			$verified = $this->verifyWebhookSignature($paypal, [
				'auth_algo' => (string) $headers->get('PAYPAL-AUTH-ALGO'),
				'cert_url' => (string) $headers->get('PAYPAL-CERT-URL'),
				'transmission_id' => (string) $headers->get('PAYPAL-TRANSMISSION-ID'),
				'transmission_sig' => (string) $headers->get('PAYPAL-TRANSMISSION-SIG'),
				'transmission_time' => (string) $headers->get('PAYPAL-TRANSMISSION-TIME'),
				'webhook_id' => $paypal->webhook_id,
				'webhook_event' => $data,
			]);
		} catch (\Exception $ex) {
			elgg_log($ex->getMessage(), 'error');

			return elgg_error_response($ex->getMessage(), REFERRER, ELGG_HTTP_BAD_REQUEST);
		}

		if (!$verified) {
			return elgg_error_response(
				'Webhook signature verification failed',
				REFERRER,
				ELGG_HTTP_BAD_REQUEST
			);
		}

		$result = elgg_trigger_event_results($data->event_type, 'paypal', ['data' => $data]);

		if ($result === false) {
			return elgg_error_response(
				'Event was not digested because one of the handlers refused to process data',
				REFERRER,
				ELGG_HTTP_INTERNAL_SERVER_ERROR
			);
		}

		return elgg_ok_response(['result' => $result]);
	}

	/**
	 * Verify webhook signature via PayPal REST API
	 *
	 * @param PaypalClient $paypal       PayPal client
	 * @param array        $verification Verification payload
	 *
	 * @return bool
	 * @throws \Exception
	 */
	protected function verifyWebhookSignature(PaypalClient $paypal, array $verification) {

		$base_url = $paypal->environment === 'production'
			? 'https://api-m.paypal.com'
			: 'https://api-m.sandbox.paypal.com';

		$http = new Client();

		$token_response = $http->post("{$base_url}/v1/oauth2/token", [
			'auth' => [$paypal->client_id, $paypal->secret],
			'form_params' => [
				'grant_type' => 'client_credentials',
			],
		]);

		$token_data = json_decode((string) $token_response->getBody());
		if (empty($token_data->access_token)) {
			throw new \Exception('Unable to obtain PayPal access token');
		}

		$verify_response = $http->post("{$base_url}/v1/notifications/verify-webhook-signature", [
			'headers' => [
				'Authorization' => "Bearer {$token_data->access_token}",
				'Content-Type' => 'application/json',
			],
			'json' => $verification,
		]);

		$verify_data = json_decode((string) $verify_response->getBody());

		return isset($verify_data->verification_status) && $verify_data->verification_status === 'SUCCESS';
	}

}
