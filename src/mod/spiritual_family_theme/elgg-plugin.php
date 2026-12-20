<?php

return [
	'plugin' => [
		'name' => 'Spiritual Family Theme',
		'version' => '0.1.0',
	],
	'bootstrap' => \SpiritualFamily\Theme\Bootstrap::class,
	'view_extensions' => [
		'elgg.css' => [
			'spiritual_family_theme/theme.css' => [],
		],
	],
];
