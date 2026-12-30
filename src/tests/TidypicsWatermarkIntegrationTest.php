<?php

declare(strict_types=1);

require_once __DIR__ . '/ElggIntegrationTestCase.php';

/**
 * Integration tests for Story S1.17 Step 2 — the image watermark path.
 *
 * Exercises TidypicsWatermark::tp_gd_watermark() against a real booted Elgg
 * and the real GD runtime, using the tidypics plugin setting and a real user
 * as the watermark owner.
 */
class TidypicsWatermarkIntegrationTest extends ElggIntegrationTestCase {

	/**
	 * @var string|null
	 */
	private $original_watermark_text;

	protected function setUp(): void {
		self::bootElgg();

		$plugin = elgg_get_plugin_from_id('tidypics');
		$this->assertInstanceOf(\ElggPlugin::class, $plugin);
		$this->original_watermark_text = $plugin->getSetting('watermark_text');

		$user = elgg_call(ELGG_IGNORE_ACCESS, function () {
			$users = elgg_get_entities(['type' => 'user', 'limit' => 1]);
			return $users ? $users[0] : null;
		});
		$this->assertInstanceOf(\ElggUser::class, $user, 'No user found to own the watermark');

		_elgg_services()->session_manager->setLoggedInUser($user);
	}

	protected function tearDown(): void {
		$plugin = elgg_get_plugin_from_id('tidypics');
		if ($plugin instanceof \ElggPlugin) {
			if ($this->original_watermark_text === null) {
				$plugin->unsetSetting('watermark_text');
			} else {
				$plugin->setSetting('watermark_text', $this->original_watermark_text);
			}
		}
	}

	private function setWatermarkText(string $text): void {
		$plugin = elgg_get_plugin_from_id('tidypics');
		$this->assertInstanceOf(\ElggPlugin::class, $plugin);
		$plugin->setSetting('watermark_text', $text);
	}

	private function makeImage(): \GdImage {
		$image = imagecreatetruecolor(200, 100);
		$this->assertInstanceOf(\GdImage::class, $image);

		$white = imagecolorallocate($image, 255, 255, 255);
		imagefilledrectangle($image, 0, 0, 199, 99, $white);

		return $image;
	}

	private function pngBytes(\GdImage $image): string {
		ob_start();
		imagepng($image);
		$bytes = ob_get_clean();
		$this->assertIsString($bytes);

		return $bytes;
	}

	public function testWhenWatermarkTextSettingIsEnabledThenGdImageBytesChange(): void {
		$this->setWatermarkText('Integration %name%');
		$image = $this->makeImage();
		$before = $this->pngBytes($image);

		\TidypicsWatermark::tp_gd_watermark($image);

		$after = $this->pngBytes($image);
		$this->assertNotSame($before, $after);
	}

	public function testWhenWatermarkTextSettingIsEmptyThenGdImageBytesAreUnchanged(): void {
		$this->setWatermarkText('');
		$image = $this->makeImage();
		$before = $this->pngBytes($image);

		\TidypicsWatermark::tp_gd_watermark($image);

		$after = $this->pngBytes($image);
		$this->assertSame($before, $after);
	}

	public function testWhenTpWatermarkGdHandlerReturnsFalseThenGdImageBytesAreUnchanged(): void {
		$this->setWatermarkText('Integration %name%');
		$handler = function (\Elgg\Event $event) {
			return false;
		};
		elgg_register_event_handler('tp_watermark', 'gd', $handler);

		$image = $this->makeImage();
		$before = $this->pngBytes($image);

		\TidypicsWatermark::tp_gd_watermark($image);

		elgg_unregister_event_handler('tp_watermark', 'gd', $handler);

		$after = $this->pngBytes($image);
		$this->assertSame($before, $after);
	}
}
