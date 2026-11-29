<?php

class AppPhpExtensionsTest extends \PHPUnit\Framework\TestCase
{
	/**
	 * Story S1.12 Step 3 guard: the rebuilt runtime environment declares
	 * the one new requirement elgg/elgg 6.3.10 added — "ext-intl": "*".
	 *
	 * Cause chain (docs/dependencies/S1.12-dependencies.md): the first
	 * composer update aborted in the resolution phase ("Problem 1:
	 * elgg/elgg 6.3.10 requires ext-intl * -> it is missing from your
	 * system") — the base image ships intl.so in extension_dir, but the
	 * repo's overwriting docker/app/php/extensions.ini never loaded it
	 * (the same overwrite mechanism behind the pdo_mysql/gd/zip hops).
	 * Remediation (commit 41ffabc): extension=intl added, app image
	 * rebuilt with an explicit PHP_VERSION=8.2, container reporting PHP
	 * 8.2.21 with intl loaded. The runtime version pin does not move.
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

	public function testRebuiltEnvironmentDeclaresExtIntl()
	{
		$this->assertSame(
			1,
			preg_match('/^extension=intl$/m', $this->iniDirectives()),
			'docker/app/php/extensions.ini must declare extension=intl — elgg/elgg 6.3.10 requires "ext-intl": "*" and this overwriting ini is the only extension-load surface the app image ships'
		);
	}
}
