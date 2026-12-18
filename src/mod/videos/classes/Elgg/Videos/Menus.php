<?php

namespace Elgg\Videos;

use ElggMenuItem;

/**
 * Menu handlers for the videos plugin
 */
class Menus {

	/**
	 * Add the videos item to the site menu
	 *
	 * @param \Elgg\Event $event 'register', 'menu:site'
	 *
	 * @return \Elgg\Menu\MenuItems
	 */
	public static function site(\Elgg\Event $event): \Elgg\Menu\MenuItems {
		$return = $event->getValue();

		$return[] = ElggMenuItem::factory([
			'name' => 'videos',
			'text' => elgg_echo('videos'),
			'href' => 'videos/all',
		]);

		return $return;
	}

	/**
	 * Add the videos item to the owner block menu
	 *
	 * @param \Elgg\Event $event 'register', 'menu:owner_block'
	 *
	 * @return \Elgg\Menu\MenuItems
	 */
	public static function ownerBlock(\Elgg\Event $event): \Elgg\Menu\MenuItems {
		$entity = $event->getParam('entity');
		$return = $event->getValue();

		if ($entity instanceof \ElggUser) {
			$return[] = ElggMenuItem::factory([
				'name' => 'videos',
				'text' => elgg_echo('videos'),
				'href' => "videos/owner/{$entity->username}",
			]);
		} elseif ($entity instanceof \ElggGroup && $entity->videos_enable !== 'no') {
			$return[] = ElggMenuItem::factory([
				'name' => 'videos',
				'text' => elgg_echo('videos:group'),
				'href' => "videos/group/{$entity->guid}",
			]);
		}

		return $return;
	}
}
