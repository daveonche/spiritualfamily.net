<?php

class AppPhpExtensionsTest extends \PHPUnit\Framework\TestCase
{
	/**
	 * Story S1.13 Step 7 guard: the PHP 8.5.13 base image compiles and
	 * loads pdo_mysql, gd, zip and intl through its own
	 * docker-php-ext-*.ini loaders, so the extension= lines this ini
	 * accumulated across S1.9–S1.12 (for the 7.4-era bases that shipped
	 * none of them) became duplicate loads — "Module ... is already
	 * loaded" startup warnings on every PHP process (observed 2026-12-02
	 * in the deployed 8.5.13 container). The lines are removed; the
	 * base's loaders are the load surface. The ini file itself must stay
	 * tracked: it overwrites the base image's extensions.ini, whose own
	 * copy carries extension= lines for every compiled module and would
	 * re-create the duplicate-load storm if allowed through.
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

	public function testIniDeclaresNoExtensionsTheBaseImageAlreadyLoads()
	{
		$contents = $this->iniDirectives();
		foreach (['pdo_mysql', 'gd', 'zip', 'intl'] as $extension) {
			$this->assertSame(
				0,
				preg_match('/^extension=' . $extension . '$/m', $contents),
				"docker/app/php/extensions.ini must not declare extension=$extension — the PHP 8.5 base image loads it through its own docker-php-ext-$extension.ini and the duplicate load emits a startup warning on every PHP process"
			);
		}
	}
}
