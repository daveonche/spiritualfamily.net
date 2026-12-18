<?php
/**
 *      Author : Gerard Kanters
 *      @package Videos
 *      Licence : GNU2
 */

elgg_gatekeeper();

$title = strip_tags((string) get_input('title'));
$description = get_input('description');
$access_id = get_input('access_id');
$tags = get_input('tags');
$guid = get_input('guid');
$share = get_input('share');
$container_guid = get_input('container_guid', elgg_get_logged_in_user_guid());
//set the action type to be embed in GPL Version. This will allow easier upgrade to commercial version
$action_type =  'embed';
$video_url = get_input('video_url');

$video_url = str_replace("feature=player_embedded&amp;", "", $video_url);
$video_url = str_replace("feature=player_detailpage&amp;", "", $video_url);
$video_url = str_replace("http://", "https://", $video_url);



elgg_make_sticky_form('videos');


if (!$title || !$description || !$video_url) {
	elgg_register_error_message(elgg_echo('videos:save:failed'));
	elgg_redirect_response();
}

$new = false;

if ($guid == 0) {
	$video = new ElggVideos();
	$video->container_guid = (int) get_input('container_guid', elgg_get_logged_in_user_guid());
	$video->variant = $action_type;
	$new = true;
} else {
	$video = get_entity($guid);
	if (!$video instanceof \ElggVideos || !$video->canEdit()) {
		elgg_register_error_message(elgg_echo('videos:save:failed'));
		elgg_redirect_response();
	}
}

$tagarray = array_filter(array_map('trim', explode(',', (string) $tags)));
	$video->title = $title;
	$video->description = $description;
	$video->access_id = $access_id;
	$video->tags = $tagarray;
	$video->video_url = $video_url;

if ($video->save()) {
	elgg_clear_sticky_form('videos');
	elgg_register_success_message(elgg_echo('videos:save:success'));
	//add to river only if new
	if ($new) {
			elgg_create_river_item(array(
        	        	'view' => 'river/object/videos/create',
                	        'action_type' => 'create',
                        	'subject_guid' => elgg_get_logged_in_user_guid(),
                        	'object_guid' => $video->guid,
                         	));
	}
	elgg_redirect_response($video->getURL());
} else {
	elgg_register_error_message(elgg_echo('videos:save:failed'));
	elgg_redirect_response('videos/all');
}
