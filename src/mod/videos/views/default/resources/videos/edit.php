<?php

elgg_gatekeeper();

$video = get_entity((int) elgg_extract('guid', $vars));
if (!$video instanceof \ElggVideos || !$video->canEdit()) {
	return elgg_error_response(elgg_echo('videos:unknown_video'));
}

set_input('guid', $video->guid);

require_once __DIR__ . '/../../../../lib/videos.php';
require __DIR__ . '/../../../../pages/videos/edit.php';
