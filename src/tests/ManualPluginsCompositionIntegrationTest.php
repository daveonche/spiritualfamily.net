<?php

declare(strict_types=1);

require_once __DIR__ . '/ElggIntegrationTestCase.php';

/**
 * Integration tests for Story S1.17 Steps 6-8 — composition of the six manual
 * plugins and the PayPal server SDK edge.
 */
class ManualPluginsCompositionIntegrationTest extends ElggIntegrationTestCase {

	const PLUGINS = [
		'sbw_campaigns',
		'tidypics',
		'videos',
		'hypepayments',
		'hypecountries',
	'hypepaypalpayments',
	];

	protected function setUp(): void {
		self::bootElgg();
	}

	public function testWhenManualPluginsAreBootedThenAllSixReportActive(): void {
		$inactive = array_values(array_filter(self::PLUGINS, function ($id) {
			return !elgg_is_active_plugin($id);
		}));

		$this->assertSame([], $inactive);
	}

	public function testWhenManualPluginDirectoriesAreCheckedThenEachHasElggPluginManifest(): void {
		$missing = array_values(array_filter(self::PLUGINS, function ($id) {
			return !is_file(dirname(__DIR__) . '/mod/' . $id . '/elgg-plugin.php');
		}));

		$this->assertSame([], $missing);
	}

	public function testWhenPluginRootsAreCheckedThenNoneShipsActiveStartPhp(): void {
		$found = array_values(array_filter(self::PLUGINS, function ($id) {
			return is_file(dirname(__DIR__) . '/mod/' . $id . '/start.php');
		}));

		$this->assertSame([], $found);
	}

	public function testWhenComposerJsonIsInspectedThenPaypalServerSdkIsPinnedAndLegacySdkAbsent(): void {
		$file = dirname(__DIR__) . '/composer.json';
		$this->assertFileExists($file);
		$composer = json_decode((string) file_get_contents($file), true);
		$this->assertIsArray($composer);

		$require = $composer['require'];
		$this->assertSame('2.4.0', $require['paypal/paypal-server-sdk']);
		$this->assertArrayNotHasKey('paypal/rest-api-sdk-php', $require);
		$this->assertTrue(class_exists(\PaypalServerSdkLib\PaypalServerSdkClientBuilder::class));
	}
}
