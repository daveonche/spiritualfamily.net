<?php

/**
 * Step 5 tests for Story S1.14 — dropped-plugin safeguard check.
 *
 * Cross-checks the full provisioned plugin set (Composer declarations,
 * the committed lock record, the plugin directory, and the manual plugin
 * manifest) against the Permanently Dropped list in docs/tech_stack.md.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class PluginProvisioningDroppedSafeguardTest extends \PHPUnit\Framework\TestCase
{
	/** Names that must be parsed from each paragraph of the dropped list. */
	const SENTINEL_THIRD_PARTY = 'aalborg_theme';
	const SENTINEL_CORE = 'embed';

	private function srcDir()
	{
		return dirname(__DIR__);
	}

	private function repoDir()
	{
		return dirname($this->srcDir());
	}

	/**
	 * Parse the Permanently Dropped section into a list of plugin names.
	 */
	private function droppedPlugins()
	{
		$doc = file_get_contents($this->repoDir() . '/docs/tech_stack.md');
		$this->assertNotFalse($doc, 'docs/tech_stack.md could not be read');
		$this->assertSame(
			1,
			preg_match('/^## Permanently Dropped\s*$(.*?)(?=^## |\z)/ms', $doc, $matches),
			'docs/tech_stack.md has no "## Permanently Dropped" section'
		);

		$names = array();
		foreach (preg_split('/\R/', $matches[1]) as $line) {
			$colon = strpos($line, ':');
			if ($colon !== false) {
				$line = substr($line, $colon + 1);
			}
			foreach (preg_split('/[,\s]+/', $line) as $name) {
				$name = trim($name, " \t.");
				if ($name !== '') {
					$names[] = strtolower($name);
				}
			}
		}

		return array_values(array_unique($names));
	}

	/**
	 * Guard against a silent parse failure making the cross-checks vacuous.
	 */
	public function testDroppedListParsesBothParagraphs()
	{
		$dropped = $this->droppedPlugins();

		$this->assertGreaterThanOrEqual(15, count($dropped), 'The dropped list parsed suspiciously few names');
		$this->assertContains(self::SENTINEL_THIRD_PARTY, $dropped, 'Third-party paragraph did not parse');
		$this->assertContains(self::SENTINEL_CORE, $dropped, 'Elgg 2.3 core paragraph did not parse');
	}

	/**
	 * Must Support: cross-check of the Composer declarations.
	 */
	public function testComposerDeclarationsContainNoDroppedPlugin()
	{
		$composer = json_decode(file_get_contents($this->srcDir() . '/composer.json'), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'composer.json is not valid JSON');

		$entries = array();
		foreach (array('require', 'require-dev') as $section) {
			if (isset($composer[$section]) && is_array($composer[$section])) {
				$entries = array_merge($entries, array_keys($composer[$section]));
			}
		}

		$this->assertNotEmpty($entries, 'composer.json declares no packages');
		$this->assertNoDroppedName($entries, 'composer.json');
	}

	/**
	 * Must Support: cross-check of the committed lock record.
	 */
	public function testLockRecordContainsNoDroppedPlugin()
	{
		$lock = json_decode(file_get_contents($this->srcDir() . '/composer.lock'), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'composer.lock is not valid JSON');

		$entries = array();
		foreach (array('packages', 'packages-dev') as $section) {
			if (isset($lock[$section]) && is_array($lock[$section])) {
				foreach ($lock[$section] as $package) {
					if (isset($package['name'])) {
						$entries[] = $package['name'];
					}
				}
			}
		}

		$this->assertNotEmpty($entries, 'composer.lock records no packages');
		$this->assertNoDroppedName($entries, 'composer.lock');
	}

	/**
	 * Must Support: cross-check of the plugin directory.
	 */
	public function testPluginDirectoryContainsNoDroppedPlugin()
	{
		$modDir = $this->srcDir() . '/mod';
		$this->assertTrue(is_dir($modDir), 'src/mod does not exist');

		$entries = array();
		foreach (scandir($modDir) as $entry) {
			if ($entry === '.' || $entry === '..') {
				continue;
			}
			$entries[] = $entry;
		}

		$this->assertNotEmpty($entries, 'src/mod holds no plugin entries');
		$this->assertNoDroppedName($entries, 'src/mod');
	}

	/**
	 * Must Support: cross-check of the manual plugin manifest.
	 */
	public function testManualManifestContainsNoDroppedPlugin()
	{
		$manifest = file_get_contents($this->repoDir() . '/docs/manual_plugins.md');
		$this->assertNotFalse($manifest, 'docs/manual_plugins.md could not be read');

		$entries = array();
		foreach (preg_split('/\R/', $manifest) as $line) {
			$line = trim($line);
			if ($line === '' || $line[0] !== '|') {
				continue;
			}
			$cells = array_map('trim', explode('|', trim($line, '|')));
			$name = isset($cells[0]) ? $cells[0] : '';
			if ($name === '' || $name === 'Plugin' || preg_match('/^:?-+:?$/', $name)) {
				continue;
			}
			$entries[] = $name;
		}

		$this->assertNotEmpty($entries, 'docs/manual_plugins.md lists no plugins');
		$this->assertNoDroppedName($entries, 'docs/manual_plugins.md');
	}

	/**
	 * Assert that no dropped plugin name appears in the given entries.
	 *
	 * @param array  $entries Candidate names (package names, directory names, manifest rows)
	 * @param string $context Human-readable description of the checked source
	 */
	private function assertNoDroppedName(array $entries, $context)
	{
		$dropped = $this->droppedPlugins();
		$hits = array();

		foreach ($entries as $entry) {
			$entry = strtolower($entry);
			foreach ($dropped as $name) {
				$pattern = '/(?<![a-z0-9_.-])' . preg_quote($name, '/') . '(?![a-z0-9_.-])/';
				if (preg_match($pattern, $entry)) {
					$hits[] = $entry . ' (matches dropped "' . $name . '")';
				}
			}
		}

		$this->assertSame(array(), $hits, $context . ' contains dropped plugin names: ' . implode(', ', $hits));
	}
}
