<?php

declare(strict_types=1);

require_once __DIR__ . '/ElggIntegrationTestCase.php';

/**
 * Integration tests for Story S1.17 Step 5 — secondary payments admin settings.
 *
 * Asserts the hypepaypalpayments manifest routes, the settings view under
 * the lowercase plugin id, the PayPal fields rendering, and the admin menu
 * target.
 */
class HypePayPalPaymentsAdminSettingsIntegrationTest extends ElggIntegrationTestCase {

	protected function setUp(): void {
		self::bootElgg();
	}

	public function testWhenHypePayPalPaymentsManifestIsLoadedThenWebhookAndCallbackRoutesAreDeclared(): void {
		$manifest = $this->loadManifest('hypepaypalpayments');

		$this->assertSame('/payments/paypal/webhooks', $manifest['routes']['payments:paypal:webhooks']['path']);
		$this->assertSame('/payments/paypal/api/success', $manifest['routes']['payments:paypal:success']['path']);
		$this->assertSame('/payments/paypal/api/cancel', $manifest['routes']['payments:paypal:cancel']['path']);
	}

	public function testWhenHypePayPalPaymentsSettingsViewIsRequestedThenLowercasePluginIdResolvesIt(): void {
		$plugin = elgg_get_plugin_from_id('hypepaypalpayments');

		$this->assertInstanceOf(\ElggPlugin::class, $plugin);
		$this->assertTrue(elgg_view_exists('plugins/hypepaypalpayments/settings'));
	}

	public function testWhenHypePayPalPaymentsSettingsViewIsRenderedThenPaypalFieldsAndWebhookLinkArePresent(): void {
		$plugin = elgg_get_plugin_from_id('hypepaypalpayments');
		$this->assertInstanceOf(\ElggPlugin::class, $plugin);

		$output = elgg_view('plugins/hypepaypalpayments/settings', ['entity' => $plugin]);

		$this->assertStringContainsString('params[sandbox_client_id]', $output);
		$this->assertStringContainsString('params[production_secret]', $output);
		$this->assertStringContainsString('/payments/paypal/webhooks', $output);
	}

	public function testWhenHypePayPalPaymentsPageMenuIsInvokedThenSettingsItemTargetsLowercasePluginId(): void {
		$menu = new \Elgg\Menu\MenuItems();
		$event = $this->pageMenuEvent($menu);

		$result = (new \hypeJunction\Paypal\PageMenu())($event);

		$item = null;
		foreach ($result as $menu_item) {
			if ($menu_item->getName() === 'payments:paypal:settings') {
				$item = $menu_item;
				break;
			}
		}

		$this->assertInstanceOf(\ElggMenuItem::class, $item);
		$this->assertSame(elgg_normalize_url('admin/plugin_settings/hypepaypalpayments'), $item->getHref());
	}
}
