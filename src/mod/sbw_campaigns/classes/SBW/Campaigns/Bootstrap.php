<?php

namespace SBW\Campaigns;

use Elgg\Event;
use Elgg\Menu\MenuItems;
use ElggMenuItem;

/**
 * Plugin boot handlers
 */
class Bootstrap {

	/**
	 * Register the campaigns site menu item
	 *
	 * @param Event $event 'register', 'menu:site'
	 * @return MenuItems
	 */
	public static function registerSiteMenu(Event $event): MenuItems {
		$return = $event->getValue();

		$return[] = ElggMenuItem::factory([
			'name' => 'campaigns',
			'href' => 'campaigns',
			'text' => elgg_echo('campaigns'),
		]);

		return $return;
	}
}
