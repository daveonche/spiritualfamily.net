<?php

/**
 * Step 3 tests for Story S1.16 — theme extension package skeleton.
 *
 * Verifies the theme plugin's manifest (identity, version, target
 * platform compatibility), its activation entry point, and the override
 * directory structure ready to receive theme overrides.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class ThemeSkeletonTest extends \PHPUnit\Framework\TestCase
{
	const PLUGIN_DIR = 'mod/spiritual_family_theme';

	private function pluginDir()
	{
		return dirname(__DIR__) . '/' . self::PLUGIN_DIR;
	}

	private function manifest()
	{
		$file = $this->pluginDir() . '/elgg-plugin.php';
		$this->assertFileExists($file);

		return include $file;
	}

	/**
	 * Must Support: "A theme extension package with a manifest declaring
	 * its identity, version, and target platform compatibility"
	 */
	public function testManifestDeclaresIdentityAndVersion()
	{
		$manifest = $this->manifest();

		$this->assertArrayHasKey('plugin', $manifest);
		$this->assertSame('Spiritual Family Theme', $manifest['plugin']['name']);
		$this->assertSame('0.1.0', $manifest['plugin']['version']);
	}

	public function testComposerDeclaresTargetPlatformCompatibility()
	{
		$file = $this->pluginDir() . '/composer.json';
		$this->assertFileExists($file);

		$composer = json_decode(file_get_contents($file), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'theme composer.json is not valid JSON');

		$this->assertSame('elgg-plugin', $composer['type']);
		$this->assertSame('>=8.5', $composer['require']['php']);
		$this->assertSame('^7.1', $composer['require']['elgg/elgg']);
	}

	/**
	 * Must Support: "An activation entry point the platform loads when
	 * the extension is enabled"
	 */
	public function testActivationEntryPointRegisteredAndLoadable()
	{
		$manifest = $this->manifest();
		$this->assertSame(\SpiritualFamily\Theme\Bootstrap::class, $manifest['bootstrap']);

		$file = $this->pluginDir() . '/classes/SpiritualFamily/Theme/Bootstrap.php';
		$this->assertFileExists($file);

		$source = file_get_contents($file);
		$this->assertStringContainsString('extends PluginBootstrap', $source);
		$this->assertStringContainsString('public function init(): void', $source);
	}

	/**
	 * Must Support: "An override directory structure ready to receive
	 * theme overrides"
	 */
	public function testOverrideDirectoryStructureReady()
	{
		$views = $this->pluginDir() . '/views/default';
		foreach (['page/elements', 'page/layouts', 'navigation', 'widgets', 'object', 'resources'] as $dir) {
			$this->assertDirectoryExists($views . '/' . $dir, "Override directory '$dir' is missing");
		}
	}

	/**
	 * Regression guard: the activation entry point must implement every
	 * PluginBootstrapInterface method, or plugin boot fatals with
	 * "contains N abstract methods".
	 */
	public function testBootstrapImplementsEveryInterfaceMethod()
	{
		$interface = dirname(__DIR__) . '/vendor/elgg/elgg/engine/classes/Elgg/PluginBootstrapInterface.php';
		$this->assertFileExists($interface);

		preg_match_all('/public function (\w+)\(/', file_get_contents($interface), $matches);
		$this->assertNotEmpty($matches[1], 'No methods found in PluginBootstrapInterface');

		$source = file_get_contents($this->pluginDir() . '/classes/SpiritualFamily/Theme/Bootstrap.php');
		$providedByBase = ['elgg', 'plugin'];
		foreach ($matches[1] as $method) {
			if (in_array($method, $providedByBase, true)) {
				continue;
			}
			$this->assertStringContainsString('public function ' . $method . '(', $source, "Bootstrap does not implement $method()");
		}
	}
}
