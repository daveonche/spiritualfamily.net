<?php
/**
 *      Author : Gerard Kanters
 *      @package Videos
 *      Licence : GNU2
 */

$guid = get_input('guid');
$video = get_entity($guid);

if ($video instanceof \ElggVideos && $video->canEdit()) {
	$container = $video->getContainerEntity();
	if ($video->delete()) {
		elgg_register_success_message(elgg_echo('videos:delete:success'));
		if ($container instanceof \ElggGroup) {
			elgg_redirect_response("videos/group/{$container->guid}");
		} else {
			elgg_redirect_response("videos/owner/{$container->username}");
		}
	}
}

elgg_register_error_message(elgg_echo('videos:delete:failed'));
elgg_redirect_response();
