<?php

class AppPhpExtensionsTest extends \PHPUnit\Framework\TestCase
{
	/**
	 * Story S1.14 Step 1 guard: the S1.13 premise that the PHP 8.5.13
	 * base image loads pdo_mysql, gd, zip and intl through its own
	 * docker-php-ext-*.ini loaders does not hold for the running image
	 * (observed 2026-12-07: conf.d holds only this repo's four ini
	 * files, and php -m loads none of the four while their .so files
	 * sit unreferenced in extension_dir). Composer's resolution run
	 * failed on ext-gd, and elgg/elgg 7.1.4 requires ext-gd and
	 * ext-intl at runtime, so the ini must declare the four modules.
	 * iconv and xml are compiled statically (php -m lists them with no
	 * ini line), so declaring them would emit "already loaded"
	 * warnings and must stay forbidden.
	 *
	 * Comment-stripped assertion: the ini's prose documents history and
	 * may say anything — the directive lines are the load surface.
	 */

	private function repoDir()
	{
		// src/tests/<this file> -> repository root
		return dirname(__DIR__, 2);
	}

	/** Semicolon-stripped ini contents (comments may say anything). */
	private function iniDirectives()
	{
		$path = $this->repoDir() . '/docker/app/php/extensions.ini';
		$this->assertFileExists($path, 'docker/app/php/extensions.ini missing');
		$contents = preg_replace('/^\s*;.*$/m', '', file_get_contents($path));
		$this->assertNotFalse($contents, 'docker/app/php/extensions.ini is not readable');
		return $contents;
	}

	public function testIniDeclaresTheRuntimeRequiredExtensions()
	{
		$contents = $this->iniDirectives();
		foreach (['gd', 'intl', 'pdo_mysql', 'zip'] as $extension) {
			$this->assertSame(
				1,
				preg_match('/^extension=' . $extension . '$/m', $contents),
				"docker/app/php/extensions.ini must declare extension=$extension — the running PHP 8.5.13 image loads none of the compiled modules without an ini line, and elgg/elgg 7.1.4 requires ext-gd and ext-intl at runtime"
			);
		}
	}

	public function testIniDeclaresNoStaticallyCompiledExtensions()
	{
		$contents = $this->iniDirectives();
		foreach (['iconv', 'xml'] as $extension) {
			$this->assertSame(
				0,
				preg_match('/^extension=' . $extension . '$/m', $contents),
				"docker/app/php/extensions.ini must not declare extension=$extension — it is compiled statically into the PHP 8.5.13 image (php -m lists it with no ini line) and the duplicate load emits a startup warning on every PHP process"
			);
		}
	}
}
