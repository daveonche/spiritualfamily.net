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

	/**
	 * Add the admin feature toggle to the entity menu
	 *
	 * @param \Elgg\Event $event 'register', 'menu:entity'
	 */
	public static function entity(\Elgg\Event $event): \Elgg\Menu\MenuItems {
		$return = $event->getValue();

		if (elgg_in_context('widgets')) {
			return $return;
		}

		$entity = $event->getParam('entity');

		if (!$entity instanceof \ElggVideos || !elgg_is_admin_logged_in()) {
			return $return;
		}

		$return[] = ElggMenuItem::factory([
			'name' => 'featured',
			'text' => elgg_echo(!empty($entity->featured) ? 'videos:toggle:unfeature' : 'videos:toggle:feature'),
			'href' => "action/toggle_metadata?guid={$entity->guid}&metadata=featured",
			'is_action' => true,
			'priority' => 175,
		]);

		return $return;
	}
}
