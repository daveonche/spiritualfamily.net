<?php

declare(strict_types=1);

namespace SpiritualFamily\Theme;

use Elgg\Event;

/**
 * Wraps the crowdfunding, gallery, and video card views in theme classes.
 *
 * Registered on the 'view' event in elgg-plugin.php, so the overrides live
 * inside the theme package and only apply while the theme is active.
 */
final class ViewWrapper {

	/**
	 * View name => theme wrapper class.
	 */
	private const WRAPPERS = [
		'object/campaign' => 'sft-campaign-card',
		'object/album' => 'sft-gallery-card',
		'object/videos' => 'sft-video-card',
	];

	/**
	 * Wrap a rendered extension card in its theme class.
	 *
	 * @param Event $event The view event
	 * @return string|null The wrapped output, or null to leave other views untouched
	 */
	public static function wrap(Event $event): ?string {
		$view = $event->getParam('view');
		if (!is_string($view) || !isset(self::WRAPPERS[$view])) {
			return null;
		}

		$value = $event->getValue();
		if (!is_string($value) || $value === '') {
			return null;
		}

		$class = self::WRAPPERS[$view];

		return "<div class=\"{$class}\">{$value}</div>";
	}
}
