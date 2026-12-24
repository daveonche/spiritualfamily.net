<?php

return [
	'plugin' => [
		'name' => 'Spiritual Family Theme',
		'version' => '0.1.0',
	],
	'bootstrap' => \SpiritualFamily\Theme\Bootstrap::class,
	'events' => [
		'view' => [
			'all' => [
				\SpiritualFamily\Theme\ViewWrapper::class . '::wrap' => [],
			],
		],
	],
	'view_extensions' => [
		'elgg.css' => [
			'spiritual_family_theme/theme.css' => [],
			'spiritual_family_theme/tidypics.css' => [],
		],
		'admin.css' => [
			'spiritual_family_theme/tidypics.css' => [],
		],
	],
];
