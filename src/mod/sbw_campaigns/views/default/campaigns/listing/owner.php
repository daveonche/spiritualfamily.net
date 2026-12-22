<?php

$options = [
	'types' => 'object',
	'subtypes' => SBW\Campaigns\Campaign::SUBTYPE,
	'no_results' => elgg_echo('campaigns:no_results'),
	'preload_owners' => true,
	'preload_containers' => true,
	'list_type' => 'gallery',
	'gallery_class' => 'campaigns-gallery',
];

$entity = elgg_extract('entity', $vars);
if ($entity instanceof ElggUser) {
	$options['owner_guids'] = (int) $entity->guid;
} else {
	$options['container_guids'] = (int) $entity->guid;
}

echo elgg_list_entities($options);
