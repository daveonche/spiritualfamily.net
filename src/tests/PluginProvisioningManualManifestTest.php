<?php

/**
 * Step 4 tests for Story S1.14 — manual plugin manifest.
 *
 * Asserts the manual plugin manifest names all six story plugins and
 * records exact versions for the provisioned entries, never "latest".
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class PluginProvisioningManualManifestTest extends \PHPUnit\Framework\TestCase
{
	/** The six manual plugins named in the story. */
	const STORY_PLUGINS = array(
		'sbw_campaigns',
		'videos',
		'faq',
		'tidypics',
		'views_counter',
		'captcha',
	);

	private function srcDir()
	{
		return dirname(__DIR__);
	}

	private function repoDir()
	{
		return dirname($this->srcDir());
	}

	/**
	 * Read the manual plugin manifest.
	 */
	private function manifest()
	{
		$manifest = file_get_contents($this->repoDir() . '/docs/manual_plugins.md');
		$this->assertNotFalse($manifest, 'docs/manual_plugins.md could not be read');

		return $manifest;
	}

	/**
	 * Table rows of a named section, each row as an array of cells.
	 *
	 * @param string $manifest Full manifest contents
	 * @param string $heading  Section heading without the leading "## "
	 */
	private function sectionRows($manifest, $heading)
	{
		$this->assertSame(
			1,
			preg_match('/^## ' . preg_quote($heading, '/') . '\s*$(.*?)(?=^## |\z)/ms', $manifest, $matches),
			'docs/manual_plugins.md has no "## ' . $heading . '" section'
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
			$rows[] = $cells;
		}

		return $rows;
	}

	/**
	 * Plugin names from the table rows of a named section.
	 *
	 * @param string $manifest Full manifest contents
	 * @param string $heading  Section heading without the leading "## "
	 */
	private function sectionPlugins($manifest, $heading)
	{
		$names = array();
		foreach ($this->sectionRows($manifest, $heading) as $cells) {
			$names[] = $cells[0];
		}

		return $names;
	}

	/**
	 * Must Support: the manifest lists each of the six story plugins.
	 */
	public function testManifestNamesAllSixStoryPlugins()
	{
		$manifest = $this->manifest();
		$names = array_merge(
			$this->sectionPlugins($manifest, 'Provisioned'),
			$this->sectionPlugins($manifest, 'Deferred')
		);

		$missing = array();
		foreach (self::STORY_PLUGINS as $plugin) {
			if (!in_array($plugin, $names, true)) {
				$missing[] = $plugin;
			}
		}

		$this->assertSame(array(), $missing, 'docs/manual_plugins.md does not name: ' . implode(', ', $missing));

		$duplicates = array();
		foreach (self::STORY_PLUGINS as $plugin) {
			$count = count(array_keys($names, $plugin, true));
			if ($count !== 1) {
				$duplicates[] = $plugin . ' (' . $count . ' rows)';
			}
		}

		$this->assertSame(array(), $duplicates, 'story plugins listed more than once: ' . implode(', ', $duplicates));
	}

	/**
	 * Must Support: every provisioned entry carries an exact version,
	 * never "latest".
	 */
	public function testProvisionedEntriesCarryExactVersions()
	{
		$manifest = $this->manifest();
		$rows = $this->sectionRows($manifest, 'Provisioned');

		$this->assertNotEmpty($rows, 'docs/manual_plugins.md has no provisioned plugin rows');

		$exact = '/^(?:commit\s+[0-9a-f]{40}|v?\d+\.\d+(?:\.\d+)?(?:\s+\(commit\s+[0-9a-f]{40}\))?)$/';
		foreach ($rows as $cells) {
			$plugin = $cells[0];
			$version = str_replace('`', '', isset($cells[2]) ? $cells[2] : '');

			$this->assertNotSame('', $version, $plugin . ' has no recorded version');
			$this->assertSame(0, preg_match('/\blatest\b/i', $version), $plugin . ' version "' . $version . '" floats "latest"');
			$this->assertSame(1, preg_match($exact, $version), $plugin . ' version "' . $version . '" is not exact');
		}

		$this->assertSame(0, preg_match('/\blatest\b/i', $manifest), 'docs/manual_plugins.md contains a floating "latest" label');
	}
}
