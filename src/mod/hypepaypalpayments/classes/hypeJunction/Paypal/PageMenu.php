<?php

namespace hypeJunction\Paypal;

use Elgg\Event;

class PageMenu {

	/**
	 * Add the PayPal admin menu items
	 *
	 * @param \Elgg\Event $event 'register', 'menu:page'
	 *
	 * @return \Elgg\Menu\MenuItems
	 */
	public function __invoke(Event $event): \Elgg\Menu\MenuItems {

		$menu = $event->getValue();

		$menu[] = \ElggMenuItem::factory([
			'name' => 'payments:paypal:settings',
			'parent_name' => 'payments',
			'href' => 'admin/plugin_settings/hypepaypalpayments',
			'text' => elgg_echo('payments:paypal:settings'),
			'icon' => 'cog',
			'context' => ['admin'],
			'section' => 'configure',
		]);

		$menu[] = \ElggMenuItem::factory([
			'name' => 'payments:paypal:transactions',
			'parent_name' => 'payments',
			'href' => 'admin/payments/paypal',
			'text' => elgg_echo('payments:paypal:transactions'),
			'icon' => 'exchange',
			'context' => ['admin'],
			'section' => 'configure',
		]);

		return $menu;
	}
}
