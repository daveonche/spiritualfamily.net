<?php

declare(strict_types=1);

require_once __DIR__ . '/ElggIntegrationTestCase.php';

/**
 * Integration tests for Story S1.17 Step 1 — campaign page rendering.
 *
 * Asserts the sbw_campaigns manifest registers the campaign route and
 * handlers from the existing Router/Bootstrap classes, with the legacy
 * bootstrap quarantined.
 */
class CampaignsRouteIntegrationTest extends ElggIntegrationTestCase {

	protected function setUp(): void {
		self::bootElgg();
	}

	public function testWhenSbwCampaignsManifestIsLoadedThenCampaignsRouteUsesRouterController(): void {
		$manifest = $this->loadManifest('sbw_campaigns');
		$route = $manifest['routes']['campaigns'];

		$this->assertSame('/campaigns/{page?}/{id?}/{filter?}/{friendly?}', $route['path']);
		$this->assertSame([\SBW\Campaigns\Router::class, 'controller'], $route['controller']);
		$this->assertTrue(is_callable($route['controller']));
	}

	public function testWhenEntityUrlEventIsReadThenRouterUrlHandlerIsRegisteredAndCallable(): void {
		$manifest = $this->loadManifest('sbw_campaigns');
		$handlers = $manifest['events']['entity:url']['object'];

		$this->assertArrayHasKey('\SBW\Campaigns\Router::urlHandler', $handlers);
		$this->assertTrue(is_callable('\SBW\Campaigns\Router::urlHandler'));
	}

	public function testWhenSiteMenuEventIsReadThenBootstrapRegisterSiteMenuIsRegisteredAndCallable(): void {
		$manifest = $this->loadManifest('sbw_campaigns');
		$handlers = $manifest['events']['register']['menu:site'];

		$this->assertArrayHasKey('\SBW\Campaigns\Bootstrap::registerSiteMenu', $handlers);
		$this->assertTrue(is_callable('\SBW\Campaigns\Bootstrap::registerSiteMenu'));
	}

	public function testWhenLegacyBootstrapIsCheckedThenOnlyQuarantinedStartPhpLegacyExists(): void {
		$plugin_dir = dirname(__DIR__) . '/mod/sbw_campaigns';

		$this->assertFileDoesNotExist($plugin_dir . '/start.php');
		$this->assertFileExists($plugin_dir . '/start.php.legacy');
	}
}
