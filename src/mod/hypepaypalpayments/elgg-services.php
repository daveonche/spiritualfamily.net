<?php

return [
	'paypal' => \DI\create(\hypeJunction\Paypal\PaypalClient::class)
		->method('setup'),

	'payments.gateways.paypal' => \DI\create(\hypeJunction\Paypal\PaypalGateway::class)
		->constructor(\DI\get('paypal')),

];
