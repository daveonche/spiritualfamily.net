<?php
/**
 * Videos navigation
 */

$tabs = [];

$tabs[] = ['name' => 'all', 'text' => elgg_echo('all'), 'href' => 'videos/all'];

$user = elgg_get_logged_in_user_entity();
if ($user instanceof \ElggUser) {
	$tabs[] = ['name' => 'mine', 'text' => elgg_echo('mine'), 'href' => "videos/owner/{$user->username}"];
	$tabs[] = ['name' => 'friends', 'text' => elgg_echo('friends'), 'href' => "videos/friends/{$user->username}"];
}

$tabs[] = ['name' => 'featured', 'text' => elgg_echo('videos:featured'), 'href' => 'videos/featured'];
$tabs[] = ['name' => 'mostviewed', 'text' => elgg_echo('videos:mostviewed'), 'href' => 'videos/mostviewed'];

echo elgg_view('navigation/tabs', ['tabs' => $tabs]);
