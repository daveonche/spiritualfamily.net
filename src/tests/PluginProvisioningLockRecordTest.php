<?php

declare(strict_types=1);

/**
 * Guard: the committed lock record resolves each of the ten packaged feature
 * plugins at the exact version declared in composer.json.
 */
class PluginProvisioningLockRecordTest extends \PHPUnit\Framework\TestCase {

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

	private function composerRequire(): array {
		$file = $this->srcDir() . '/composer.json';
		$this->assertFileExists($file, 'composer.json is missing');
		$data = json_decode((string) file_get_contents($file), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'composer.json is not valid JSON');
		$this->assertIsArray($data, 'composer.json did not decode to an array');
		$this->assertArrayHasKey('require', $data, 'composer.json has no require section');

		return $data['require'];
	}

	private function lockPackages(): array {
		$file = $this->srcDir() . '/composer.lock';
		$this->assertFileExists($file, 'composer.lock is missing');
		$data = json_decode((string) file_get_contents($file), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'composer.lock is not valid JSON');
		$this->assertIsArray($data, 'composer.lock did not decode to an array');

		$packages = [];
		foreach (array_merge($data['packages'] ?? [], $data['packages-dev'] ?? []) as $package) {
			if (isset($package['name'])) {
				$packages[$package['name']] = $package;
			}
		}

		return $packages;
	}

	public function testLockRecordsEachPinnedPluginAtDeclaredVersion(): void {
		$require = $this->composerRequire();
		$lock = $this->lockPackages();
		$normalize = static fn(string $v): string => ltrim($v, 'v');

		foreach (self::PLUGINS as $plugin) {
			$this->assertArrayHasKey($plugin, $require, "composer.json does not declare {$plugin}");
			$this->assertArrayHasKey($plugin, $lock, "composer.lock does not record {$plugin}");
			$this->assertArrayHasKey('version', $lock[$plugin], "lock record for {$plugin} has no version");
			$this->assertSame(
				$normalize($require[$plugin]),
				$normalize($lock[$plugin]['version']),
				"{$plugin} lock version does not match its exact declaration"
			);
		}
	}
}
