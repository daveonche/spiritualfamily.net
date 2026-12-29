import 'jquery';
import Ajax from 'elgg/Ajax';
import elgg from 'elgg';
import i18n from 'elgg/i18n';

const sdkPromises = {};

const loadSdk = (clientId, currency) => {
	if (window.paypal && window.paypal.Buttons) {
		return Promise.resolve(window.paypal);
	}

	const key = `${clientId}:${currency}`;
	if (sdkPromises[key]) {
		return sdkPromises[key];
	}

	const src = `https://www.paypal.com/sdk/js?client-id=${encodeURIComponent(clientId)}&currency=${encodeURIComponent(currency)}&intent=capture`;
	sdkPromises[key] = new Promise((resolve, reject) => {
		const script = document.createElement('script');
		script.src = src;
		script.async = true;
		script.onload = () => {
			if (window.paypal && window.paypal.Buttons) {
				resolve(window.paypal);
			} else {
				reject(new Error('PayPal SDK failed to load'));
			}
		};
		script.onerror = () => reject(new Error('PayPal SDK failed to load'));
		document.head.appendChild(script);
	});

	return sdkPromises[key];
};

const showError = ($container, message) => {
	$container.find('.paypal-errors').removeClass('hidden').text(message);
};

const init = (root) => {
	const $container = $(root);
	if ($container.data('paypalInitialized')) {
		return;
	}
	$container.data('paypalInitialized', true);

	const $form = $container.closest('form');
	const $element = $container.find('.paypal-element');
	if (!$element.length) {
		return;
	}

	const $paymentId = $form.find('input[name="paypal_payment_id"]');
	const $orderId = $form.find('input[name="paypal_order_id"]');
	const requiredAttr = $paymentId.attr('data-required');
	const required = typeof requiredAttr !== 'undefined' && requiredAttr !== 'false' && requiredAttr !== '0';

	$form.on('submit.paypal', (e) => {
		if (required && !$paymentId.val()) {
			e.preventDefault();
			showError($container, i18n.echo('payments:paypal:authorize:required'));
		}
	});

	const clientIds = elgg.data.paypal_client || {};
	const clientId = clientIds[elgg.data.paypal_env];
	if (!clientId) {
		showError($container, i18n.echo('payments:paypal:api:configuration_error'));
		return;
	}

	const ajax = new Ajax(false);
	const config = $container.data('config') || {};
	const buttons = {
		style: config.style,
		createOrder: () => {
			$container.find('.paypal-errors').addClass('hidden').text('');
			return ajax.action($container.attr('data-create-payment-url'), {
				data: ajax.objectify($form)
			}).then((data) => {
				if (!data || !data.order || !data.order.id) {
					throw new Error('Missing PayPal order id');
				}
				return data.order.id;
			}).catch((err) => {
				console.error(err);
				showError($container, i18n.echo('payments:paypal:pay:failed'));
				throw err;
			});
		},
		onApprove: (data) => {
			$paymentId.val(data.orderID);
			$orderId.val(data.orderID);
			$form.find('[type="submit"]').prop('disabled', false);
		},
		onError: (err) => {
			console.error(err);
			showError($container, i18n.echo('payments:paypal:pay:failed'));
		}
	};

	loadSdk(clientId, $container.data('currency') || 'EUR').then((paypal) => {
		paypal.Buttons(buttons).render($element[0]);
	}).catch((err) => {
		console.error(err);
		showError($container, i18n.echo('payments:paypal:api:connection_error'));
	});
};

$(document).ready(() => {
	const initAll = (context = document) => {
		$(context).find('[data-paypal]').addBack('[data-paypal]').each(function () {
			init(this);
		});
	};
	initAll();
	const observer = new MutationObserver((mutations) => {
		mutations.forEach((mutation) => {
			mutation.addedNodes.forEach((node) => {
				if (node.nodeType === 1) {
					initAll(node);
				}
			});
		});
	});
	observer.observe(document.body, {childList: true, subtree: true});
});
