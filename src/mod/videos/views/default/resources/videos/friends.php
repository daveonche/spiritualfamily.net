<?php

$user = elgg_get_user_by_username((string) elgg_extract('username', $vars));
if (!$user) {
	elgg_redirect_response('videos/all');
	return;
}

elgg_set_page_owner_guid($user->guid);

require __DIR__ . '/../../../../pages/videos/friends.php';
