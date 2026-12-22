<?php

use SBW\Campaigns\Campaign;

$entity = elgg_extract('entity', $vars);

if (!$entity instanceof Campaign) {
	return;
}

$collection = elgg_get_access_collection((int) $entity->write_access_id);
$managers = $collection ? $collection->getMembers() : [];
if (!$managers) {
	return;
}

echo elgg_view_entity_list($managers, [
	'full_view' => false,
	'pagination' => false,
	'pagination_type' => false,
]);
