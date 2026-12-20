<?php

/**
 * Step 6 tests for Story S1.14 — error-free plugin recognition.
 *
 * Cross-checks the provisioned plugin set (Composer packages of type
 * elgg-plugin in the committed lock record plus the Provisioned table of
 * the manual plugin manifest) against the plugin directory, and asserts
 * every provisioned plugin carries a parseable Elgg 7 static config.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class PluginProvisioningRecognitionTest extends \PHPUnit\Framework\TestCase
{
	/** Composer packages of type elgg-plugin recorded in the lock file. */
	const EXPECTED_COMPOSER_PLUGINS = 10;

	/** Manual plugins listed in the Provisioned table of the manifest (3 from S1.14, 3 added in S1.16 Step 2). */
	const EXPECTED_MANUAL_PLUGINS = 6;

	private function srcDir()
	{
		return dirname(__DIR__);
	}

	private function repoDir()
	{
		return dirname($this->srcDir());
	}

	/**
	 * Composer-managed plugin package names from the committed lock record.
	 */
	private function composerPlugins()
	{
		$lock = json_decode(file_get_contents($this->srcDir() . '/composer.lock'), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'composer.lock is not valid JSON');

		$names = array();
		foreach (array('packages', 'packages-dev') as $section) {
			if (!isset($lock[$section]) || !is_array($lock[$section])) {
				continue;
			}
			foreach ($lock[$section] as $package) {
				if (isset($package['type'], $package['name']) && $package['type'] === 'elgg-plugin') {
					$names[] = $package['name'];
				}
			}
		}

		return $names;
	}

	/**
	 * Manual plugin names from the Provisioned table of the manifest.
	 */
	private function manualPlugins()
	{
		$manifest = file_get_contents($this->repoDir() . '/docs/manual_plugins.md');
		$this->assertNotFalse($manifest, 'docs/manual_plugins.md could not be read');
		$this->assertSame(
			1,
			preg_match('/^## Provisioned\s*$(.*?)(?=^## |\z)/ms', $manifest, $matches),
			'docs/manual_plugins.md has no "## Provisioned" section'
		);

		$names = array();
		foreach (preg_split('/\R/', $matches[1]) as $line) {
			$line = trim($line);
			if ($line === '' || $line[0] !== '|') {
				continue;
			}
			$cells = array_map('trim', explode('|', trim($line, '|')));
			$name = isset($cells[0]) ? $cells[0] : '';
			if ($name === '' || $name === 'Plugin' || preg_match('/^:?-+:?$/', $name)) {
				continue;
			}
			$names[] = $name;
		}

		return $names;
	}

	/**
	 * Directory name for a Composer package (vendor/name -> name).
	 */
	private function pluginDirName($package)
	{
		$parts = explode('/', $package);
		return end($parts);
	}

	/**
	 * Every provisioned plugin name mapped to its directory name.
	 */
	private function provisionedPlugins()
	{
		$plugins = array();
		foreach ($this->composerPlugins() as $package) {
			$plugins[] = $this->pluginDirName($package);
		}
		foreach ($this->manualPlugins() as $name) {
			$plugins[] = $name;
		}

		return array_values(array_unique($plugins));
	}

	/**
	 * Guard against a silent parse failure making the cross-checks vacuous.
	 */
	public function testProvisionedSetParsesBothSources()
	{
		$this->assertCount(self::EXPECTED_COMPOSER_PLUGINS, $this->composerPlugins(), 'composer.lock records an unexpected number of elgg-plugin packages');
		$this->assertCount(self::EXPECTED_MANUAL_PLUGINS, $this->manualPlugins(), 'docs/manual_plugins.md lists an unexpected number of provisioned plugins');
	}

	/**
	 * Must Support: every provisioned plugin is present in the plugin directory.
	 */
	public function testEveryProvisionedPluginDirectoryExists()
	{
		$missing = array();
		foreach ($this->provisionedPlugins() as $plugin) {
			if (!is_dir($this->srcDir() . '/mod/' . $plugin)) {
				$missing[] = $plugin;
			}
		}

		$this->assertSame(array(), $missing, 'src/mod is missing provisioned plugins: ' . implode(', ', $missing));
	}

	/**
	 * Must Support: every provisioned plugin carries an Elgg 7 static config.
	 */
	public function testEveryProvisionedPluginHasStaticConfig()
	{
		$missing = array();
		foreach ($this->provisionedPlugins() as $plugin) {
			if (!is_file($this->srcDir() . '/mod/' . $plugin . '/elgg-plugin.php')) {
				$missing[] = $plugin;
			}
		}

		$this->assertSame(array(), $missing, 'plugins without elgg-plugin.php: ' . implode(', ', $missing));
	}

	/**
	 * Must Support: no provisioned plugin ships a legacy start.php, which
	 * Elgg 7 flags as an unsupported plugin version in the plugin listing.
	 */
	public function testNoProvisionedPluginHasLegacyStartPhp()
	{
		$found = array();
		foreach ($this->provisionedPlugins() as $plugin) {
			if (is_file($this->srcDir() . '/mod/' . $plugin . '/start.php')) {
				$found[] = $plugin;
			}
		}

		$this->assertSame(array(), $found, 'plugins with a legacy start.php: ' . implode(', ', $found));
	}

	/**
	 * Must Support: no static config raises a parse error during discovery.
	 */
	public function testEveryStaticConfigParses()
	{
		foreach ($this->provisionedPlugins() as $plugin) {
			$file = $this->srcDir() . '/mod/' . $plugin . '/elgg-plugin.php';
			if (!is_file($file)) {
				continue;
			}
			try {
				token_get_all(file_get_contents($file), TOKEN_PARSE);
			} catch (\ParseError $e) {
				$this->fail($plugin . ' elgg-plugin.php has a parse error: ' . $e->getMessage());
			}
		}

		$this->assertTrue(true);
	}

	/**
	 * Regression: the data_views static config added in this step returns an array.
	 */
	public function testDataViewsStaticConfigReturnsArray()
	{
		$file = $this->srcDir() . '/mod/data_views/elgg-plugin.php';
		$this->assertFileExists($file, 'data_views has no elgg-plugin.php');

		$config = include $file;
		$this->assertTrue(is_array($config), 'data_views elgg-plugin.php did not return an array');
		$this->assertArrayHasKey('plugin', $config, 'data_views elgg-plugin.php has no plugin section');
	}

	/**
	 * Regression: Elgg 7.1 removed \Elgg\Menus\Filter::registerFilterTabs
	 * (replaced by registerAllFilterTab/registerMineFilterTab). A stale
	 * reference logs "Handler ... is not callable" on every filter menu render.
	 *
	 * The gap was closed by coldtrick/questions v16.0.1, which no longer
	 * references the removed handler. This test now asserts zero references
	 * across the provisioned set.
	 */
	public function testNoProvisionedPluginReferencesRemovedFilterTabsHandler()
	{
		$found = array();
		foreach ($this->provisionedPlugins() as $plugin) {
			$file = $this->srcDir() . '/mod/' . $plugin . '/elgg-plugin.php';
			if (!is_file($file)) {
				continue;
			}
			if (strpos(file_get_contents($file), 'Menus\\Filter::registerFilterTabs') !== false) {
				$found[] = $plugin;
			}
		}

		$this->assertSame(array(), $found, 'provisioned plugins still reference the removed registerFilterTabs handler');
	}
}
