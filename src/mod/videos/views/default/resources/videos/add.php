<?php

elgg_gatekeeper();

$guid = (int) elgg_extract('guid', $vars, 0);
if ($guid) {
	$container = get_entity($guid);
	if ($container instanceof \ElggEntity && $container->canWriteToContainer(0, 'object', 'videos')) {
		elgg_set_page_owner_guid($container->guid);
	}
}

require_once __DIR__ . '/../../../../lib/videos.php';
require __DIR__ . '/../../../../pages/videos/add.php';
