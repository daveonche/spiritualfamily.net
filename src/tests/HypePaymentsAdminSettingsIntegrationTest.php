<?php

declare(strict_types=1);

require_once __DIR__ . '/ElggIntegrationTestCase.php';

/**
 * Integration tests for Story S1.17 Step 4 — primary payments admin settings.
 *
 * Asserts the hypepayments manifest, the settings view under the lowercase
 * plugin id, the environment select rendering, and the admin menu target.
 */
class HypePaymentsAdminSettingsIntegrationTest extends ElggIntegrationTestCase {

	protected function setUp(): void {
		self::bootElgg();
	}

	public function testWhenHypePaymentsManifestIsLoadedThenVersionAndTransactionEntityAreDeclared(): void {
		$manifest = $this->loadManifest('hypepayments');

		$this->assertSame('6.0.0', $manifest['plugin']['version']);
		$this->assertSame(\hypeJunction\Payments\Transaction::class, $manifest['entities'][0]['class']);
		$this->assertTrue(class_exists(\hypeJunction\Payments\Transaction::class));
	}

	public function testWhenHypePaymentsSettingsViewIsRequestedThenLowercasePluginIdResolvesIt(): void {
		$plugin = elgg_get_plugin_from_id('hypepayments');

		$this->assertInstanceOf(\ElggPlugin::class, $plugin);
		$this->assertTrue(elgg_view_exists('plugins/hypepayments/settings'));
	}

	public function testWhenHypePaymentsSettingsViewIsRenderedThenEnvironmentSelectIsPresent(): void {
		$plugin = elgg_get_plugin_from_id('hypepayments');
		$this->assertInstanceOf(\ElggPlugin::class, $plugin);

		$output = elgg_view('plugins/hypepayments/settings', ['entity' => $plugin]);

		$this->assertStringContainsString('params[environment]', $output);
		$this->assertStringContainsString('value="sandbox"', $output);
		$this->assertStringContainsString('value="production"', $output);
	}

	public function testWhenHypePaymentsPageMenuIsInvokedThenSettingsItemTargetsLowercasePluginId(): void {
		$menu = new \Elgg\Menu\MenuItems();
		$event = $this->pageMenuEvent($menu);

		(new \hypeJunction\Payments\PageMenu())($event);

		$item = null;
		foreach ($menu as $menu_item) {
			if ($menu_item->getName() === 'payments:settings') {
				$item = $menu_item;
				break;
			}
		}

		$this->assertInstanceOf(\ElggMenuItem::class, $item);
		$this->assertSame(elgg_normalize_url('admin/plugin_settings/hypepayments'), $item->getHref());
	}
}
