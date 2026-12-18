<?php

$video = get_entity((int) elgg_extract('guid', $vars));
if (!$video instanceof \ElggVideos) {
	return elgg_error_response(elgg_echo('videos:unknown_video'), '', ELGG_HTTP_NOT_FOUND);
}

set_input('guid', $video->guid);

$container = $video->getContainerEntity();
if ($container instanceof \ElggEntity) {
	elgg_set_page_owner_guid($container->guid);
}

require __DIR__ . '/../../../../pages/videos/view.php';
