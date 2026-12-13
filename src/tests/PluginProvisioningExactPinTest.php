<?php

declare(strict_types=1);

/**
 * Guard: the ten packaged feature plugins are declared at the exact
 * versions recorded in the tech-stack compatibility matrix.
 */
class PluginProvisioningExactPinTest extends \PHPUnit\Framework\TestCase {

	const PLUGINS = [
		'coldtrick/event_manager',
		'coldtrick/newsletter',
		'coldtrick/questions',
		'coldtrick/site_announcements',
		'coldtrick/group_tools',
		'coldtrick/blog_tools',
		'coldtrick/profile_manager',
		'coldtrick/widget_manager',
		'coldtrick/analytics',
		'elgg/data_views',
	];

	private function srcDir(): string {
		return dirname(__DIR__);
	}

	private function matrixVersions(): array {
		$file = dirname(__DIR__, 2) . '/docs/tech_stack.md';
		$this->assertFileExists($file, 'tech_stack.md is missing');
		$text = (string) file_get_contents($file);
		$start = strpos($text, '## Compatibility Matrix');
		$this->assertNotFalse($start, 'tech_stack.md has no Compatibility Matrix section');
		$section = substr($text, $start);
		$end = strpos($section, "\n## ", 1);
		if ($end !== false) {
			$section = substr($section, 0, $end);
		}

		$versions = [];
		preg_match_all('/^\|\s*([^\s|]+)\s+(v?[0-9][^\s|]*)\s*\|/m', $section, $matches, PREG_SET_ORDER);
		foreach ($matches as $match) {
			$versions[$match[1]] = $match[2];
		}

		return $versions;
	}

	private function composerRequire(): array {
		$file = $this->srcDir() . '/composer.json';
		$this->assertFileExists($file, 'composer.json is missing');
		$data = json_decode((string) file_get_contents($file), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'composer.json is not valid JSON');
		$this->assertIsArray($data, 'composer.json did not decode to an array');
		$this->assertArrayHasKey('require', $data, 'composer.json has no require section');

		return $data['require'];
	}

	public function testCompatibilityMatrixRecordsAllTenPlugins(): void {
		$matrix = $this->matrixVersions();
		foreach (self::PLUGINS as $plugin) {
			$this->assertArrayHasKey($plugin, $matrix, "Compatibility Matrix does not record {$plugin}");
		}
	}

	public function testTenPluginsDeclaredAtExactRecordedVersions(): void {
		$matrix = $this->matrixVersions();
		$require = $this->composerRequire();
		foreach (self::PLUGINS as $plugin) {
			$this->assertArrayHasKey($plugin, $require, "composer.json does not declare {$plugin}");
			$this->assertSame($matrix[$plugin], $require[$plugin], "{$plugin} is not declared at its recorded version {$matrix[$plugin]}");
		}
	}

	public function testTenPluginConstraintsContainNoRangeOperators(): void {
		$require = $this->composerRequire();
		foreach (self::PLUGINS as $plugin) {
			$this->assertArrayHasKey($plugin, $require, "composer.json does not declare {$plugin}");
			$this->assertDoesNotMatchRegularExpression('/[<>*~^|,]/', $require[$plugin], "{$plugin} constraint {$require[$plugin]} uses a range or floating operator");
		}
	}
}
