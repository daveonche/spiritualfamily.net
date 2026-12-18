<?php

$group = get_entity((int) elgg_extract('guid', $vars));
if (!$group instanceof \ElggGroup) {
	elgg_redirect_response('videos/all');
	return;
}

elgg_set_page_owner_guid($group->guid);

require __DIR__ . '/../../../../pages/videos/owner.php';
