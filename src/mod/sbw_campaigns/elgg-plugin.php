<?php

use SBW\Campaigns\Router;

return [
	'plugin' => [
		'name' => 'Crowdfunding Campaigns',
		'version' => '0.0.0',
	],
	'entities' => [
		[
			'type' => 'object',
			'subtype' => 'campaign',
			'class' => \SBW\Campaigns\Campaign::class,
			'capabilities' => [
				'commentable' => true,
				'header_image' => true,
				'likable' => true,
				'restorable' => true,
				'river_emittable' => true,
				'searchable' => true,
			],
		],
		[
			'type' => 'object',
			'subtype' => 'campaign_balance',
			'class' => \SBW\Campaigns\Balance::class,
			'capabilities' => [
				'restorable' => true,
			],
		],
		[
			'type' => 'object',
			'subtype' => 'campaign_commitment',
			'class' => \SBW\Campaigns\Commitment::class,
			'capabilities' => [
				'restorable' => true,
			],
		],
		[
			'type' => 'object',
			'subtype' => 'campaign_contribution',
			'class' => \SBW\Campaigns\Contribution::class,
			'capabilities' => [
				'restorable' => true,
			],
		],
		[
			'type' => 'object',
			'subtype' => 'campaign_donation',
			'class' => \SBW\Campaigns\Donation::class,
			'capabilities' => [
				'restorable' => true,
			],
		],
		[
			'type' => 'object',
			'subtype' => 'campaign_donor',
			'class' => \SBW\Campaigns\Donor::class,
			'capabilities' => [
				'restorable' => true,
			],
		],
		[
			'type' => 'object',
			'subtype' => 'campaign_news',
			'class' => \SBW\Campaigns\NewsItem::class,
			'capabilities' => [
				'commentable' => true,
				'header_image' => true,
				'likable' => true,
				'restorable' => true,
				'river_emittable' => true,
				'searchable' => true,
			],
		],
		[
			'type' => 'object',
			'subtype' => 'campaign_relief_item',
			'class' => \SBW\Campaigns\ReliefItem::class,
			'capabilities' => [
				'restorable' => true,
			],
		],
		[
			'type' => 'object',
			'subtype' => 'campaign_reward',
			'class' => \SBW\Campaigns\Reward::class,
			'capabilities' => [
				'restorable' => true,
			],
		],
	],
	'routes' => [
		'campaigns' => [
			'path' => '/campaigns/{page?}/{id?}/{filter?}/{friendly?}',
			'controller' => [Router::class, 'controller'],
		],
	],
	'events' => [
		[
			'event' => 'entity:url',
			'type' => 'object',
			'handler' => [Router::class, 'urlHandler'],
		],
		[
			'event' => 'register',
			'type' => 'menu:site',
			'handler' => [\SBW\Campaigns\Bootstrap::class, 'registerSiteMenu'],
		],
	],
];
