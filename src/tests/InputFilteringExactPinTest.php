<?php

declare(strict_types=1);

/**
 * Guard: the shared input-filtering dependency is declared at one exact
 * version, with no range or floating constraint.
 */
class InputFilteringExactPinTest extends \PHPUnit\Framework\TestCase {

	const PACKAGE = 'htmlawed/htmlawed';

	private function composerRequire(): array {
		$file = dirname(__DIR__) . '/composer.json';
		$this->assertFileExists($file, 'composer.json is missing');
		$data = json_decode((string) file_get_contents($file), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'composer.json is not valid JSON');
		$this->assertIsArray($data, 'composer.json did not decode to an array');
		$this->assertArrayHasKey('require', $data, 'composer.json has no require section');

		return $data['require'];
	}

	public function testInputFilteringDependencyDeclaredAtExactVersion(): void {
		$require = $this->composerRequire();
		$this->assertArrayHasKey(self::PACKAGE, $require, 'composer.json does not declare ' . self::PACKAGE);
		$constraint = $require[self::PACKAGE];
		$this->assertDoesNotMatchRegularExpression('/[<>*~^|,]/', $constraint, "constraint {$constraint} uses a range or floating operator");
		$this->assertMatchesRegularExpression('/^v?[0-9]+(\.[0-9]+)+$/', $constraint, "constraint {$constraint} is not a single exact version");
	}

	public function testDeclaredInputFilteringVersionMatchesResolvedLockVersion(): void {
		$require = $this->composerRequire();
		$this->assertArrayHasKey(self::PACKAGE, $require, 'composer.json does not declare ' . self::PACKAGE);
		$declared = $require[self::PACKAGE];

		$lockFile = dirname(__DIR__) . '/composer.lock';
		$this->assertFileExists($lockFile, 'composer.lock is missing');
		$lock = json_decode((string) file_get_contents($lockFile), true);
		$this->assertSame(JSON_ERROR_NONE, json_last_error(), 'composer.lock is not valid JSON');
		$this->assertIsArray($lock, 'composer.lock did not decode to an array');

		$packages = array_merge($lock['packages'] ?? [], $lock['packages-dev'] ?? []);
		$found = null;
		foreach ($packages as $package) {
			if (($package['name'] ?? null) === self::PACKAGE) {
				$found = $package;
				break;
			}
		}
		$this->assertNotNull($found, 'composer.lock does not record ' . self::PACKAGE);
		$this->assertArrayHasKey('version', $found, 'lock record for ' . self::PACKAGE . ' has no version');

		$normalize = static fn(string $v): string => ltrim($v, 'v');
		$this->assertSame($normalize($declared), $normalize($found['version']), 'declared version does not match the resolved lock version');
	}
}
