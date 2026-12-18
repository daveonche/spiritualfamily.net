<?php
/**
 *      Author : Gerard Kanters
 *      @package Videos
 *      Licence : GNU2
 */

elgg_push_breadcrumb(elgg_echo('videos:featured'));

elgg_register_title_button();

$offset = (int)get_input('offset', 0);
$options = [
	'type' => 'object',
	'subtype' => 'videos',
	'full_view' => false,
	'metadata_name_value_pairs' => [
		[
			'name' => 'featured',
			'value' => true,
		],
	],
];
$content = elgg_list_entities($options);

$title = elgg_echo('videos:featured');

$body = elgg_view_layout('content', array(
	'filter_context' => 'Featured',
	'content' => $content,
	'title' => $title,
	'filter_override' => elgg_view('videos/nav'),
	'sidebar' => elgg_view('videos/sidebar'),
));

echo elgg_view_page($title, $body);
