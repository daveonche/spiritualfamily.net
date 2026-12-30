<?php

declare(strict_types=1);

require_once __DIR__ . '/ElggIntegrationTestCase.php';

/**
 * Integration tests for Story S1.17 Step 3 — self-contained country flags.
 *
 * Asserts the hypecountries manifest points the countries/ view path at a
 * plugin-local directory that ships the flag SVGs, and that the theme
 * sandbox country view extension and view file exist.
 */
class CountriesFlagsIntegrationTest extends ElggIntegrationTestCase {

	protected function setUp(): void {
		self::bootElgg();
	}

	public function testWhenHypecountriesManifestIsLoadedThenCountriesViewPathIsPluginLocal(): void {
		$manifest = $this->loadManifest('hypecountries');
		$path = $manifest['views']['default']['countries/'];

		$this->assertSame(dirname(__DIR__) . '/mod/hypecountries/assets/svg/', $path);
		$this->assertDirectoryExists($path);
	}

	public function testWhenCountryFlagAssetsAreListedThen256SvgFlagsShipInsidePlugin(): void {
		$files = glob(dirname(__DIR__) . '/mod/hypecountries/assets/svg/*.svg');

		$this->assertIsArray($files);
		$this->assertCount(256, $files);
		$this->assertFileExists(dirname(__DIR__) . '/mod/hypecountries/assets/svg/us.svg');
	}

	public function testWhenThemeSandboxCountryViewIsCheckedThenViewExtensionAndFileExist(): void {
		$manifest = $this->loadManifest('hypecountries');
		$extensions = $manifest['view_extensions']['theme_sandbox/forms'];

		$this->assertArrayHasKey('theme_sandbox/forms/countries', $extensions);
		$this->assertFileExists(dirname(__DIR__) . '/mod/hypecountries/views/default/theme_sandbox/forms/countries.php');
	}
}
