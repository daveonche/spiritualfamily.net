<?php

return [
	'plugin' => [
		'name' => 'Videos',
		'version' => '2.3',
	],
	'entities' => [
		[
			'type' => 'object',
			'subtype' => 'videos',
			'class' => ElggVideos::class,
			'capabilities' => [
				'commentable' => true,
				'likable' => true,
				'searchable' => true,
			],
		],
	],
	'actions' => [
		'videos/save' => [],
		'videos/delete' => [],
		'toggle_metadata' => [],
	],
	'routes' => [
		'collection:object:videos:all' => [
			'path' => '/videos/all',
			'resource' => 'videos/all',
		],
		'collection:object:videos:featured' => [
			'path' => '/videos/featured',
			'resource' => 'videos/featured',
		],
		'collection:object:videos:mostviewed' => [
			'path' => '/videos/mostviewed',
			'resource' => 'videos/mostviewed',
		],
		'collection:object:videos:owner' => [
			'path' => '/videos/owner/{username}',
			'resource' => 'videos/owner',
		],
		'collection:object:videos:friends' => [
			'path' => '/videos/friends/{username}',
			'resource' => 'videos/friends',
			'required_plugins' => ['friends'],
		],
		'collection:object:videos:group' => [
			'path' => '/videos/group/{guid}',
			'resource' => 'videos/group',
			'required_plugins' => ['groups'],
			'options' => ['group_tool' => 'videos'],
		],
		'view:object:videos' => [
			'path' => '/videos/view/{guid}/{title?}',
			'resource' => 'videos/view',
		],
		'add:object:videos' => [
			'path' => '/videos/add/{guid?}',
			'resource' => 'videos/add',
		],
		'edit:object:videos' => [
			'path' => '/videos/edit/{guid}',
			'resource' => 'videos/edit',
		],
		'collection:object:videos:youtube' => [
			'path' => '/videos/youtube',
			'resource' => 'videos/youtube',
		],
		'collection:object:videos:popular' => [
			'path' => '/videos/popular',
			'resource' => 'videos/popular',
		],
	],
	'events' => [
		'register' => [
			'menu:site' => [
				'Elgg\\Videos\\Menus::site' => [],
			],
			'menu:owner_block' => [
				'Elgg\\Videos\\Menus::ownerBlock' => [],
			],
			'menu:entity' => [
				'Elgg\\Videos\\Menus::entity' => [],
			],
		],
		'view' => [
			'output/longtext' => [
				'Elgg\\Videos\\ViewFilter::filter' => ['priority' => 500],
			],
			'output/plaintext' => [
				'Elgg\\Videos\\ViewFilter::filter' => ['priority' => 500],
			],
		],
	],
	'notifications' => [
		'object' => [
			'videos' => [
				'create' => [
					Elgg\Videos\NotificationHandler::class => [],
				],
			],
		],
	],
	'view_extensions' => [
		'page/elements/sidebar' => [
			'page/elements/search' => ['priority' => 400],
		],
		'elgg.css' => [
			'videos/css' => [],
		],
	],
	'widgets' => [
		[
			'id' => 'videos',
			'context' => ['dashboard', 'profile', 'main', 'index'],
		],
	],
	'group_tools' => [
		'videos',
	],
];
