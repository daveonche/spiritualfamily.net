<?php

echo elgg_list_entities([
	'types' => 'object',
	'subtypes' => SBW\Campaigns\Campaign::SUBTYPE,
	'no_results' => elgg_echo('campaigns:no_results'),
	'preload_owners' => true,
	'preload_containers' => true,
	'list_type' => 'gallery',
	'gallery_class' => 'campaigns-gallery',
]);
