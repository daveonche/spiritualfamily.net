<?php

/**
 * Shared boot and helper methods for the Story S1.17 integration tests.
 *
 * Boots the real Elgg application once per PHPUnit process (the development
 * database and the active plugin set are used) and loads the real plugin
 * manifests. Plugin classes are autoloaded by booted Elgg.
 */
abstract class ElggIntegrationTestCase extends \PHPUnit\Framework\TestCase {

	/**
	 * @var bool
	 */
	private static $elgg_booted = false;

	/**
	 * Boot the real Elgg application once per process.
	 *
	 * @return void
	 */
	protected static function bootElgg(): void {
		if (self::$elgg_booted) {
			return;
		}

		$app = \Elgg\Application::getInstance();
		$app->start();

		self::$elgg_booted = true;
	}

	/**
	 * Load a real plugin manifest from src/mod/<plugin>/elgg-plugin.php.
	 *
	 * @param string $plugin Plugin id
	 * @return array
	 */
	protected function loadManifest(string $plugin): array {
		$file = dirname(__DIR__) . '/mod/' . $plugin . '/elgg-plugin.php';
		$this->assertFileExists($file, "Manifest missing for {$plugin}");

		$manifest = include $file;
		$this->assertIsArray($manifest, "Manifest for {$plugin} did not return an array");

		return $manifest;
	}

	/**
	 * Build a real Elgg Event for the register/menu:page event.
	 *
	 * @param \Elgg\Menu\MenuItems $menu Menu collection
	 * @return \Elgg\Event
	 */
	protected function pageMenuEvent(\Elgg\Menu\MenuItems $menu): \Elgg\Event {
		return new \Elgg\Event(elgg(), 'register', 'menu:page', $menu);
	}
}
