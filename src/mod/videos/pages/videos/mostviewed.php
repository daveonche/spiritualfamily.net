<?php
/**
 *      Author : Gerard Kanters
 *      @package Videos
 *      Licence : GNU2
 */

elgg_push_breadcrumb(elgg_echo('videos:mostviewed'));

elgg_register_title_button();

$offset = (int)get_input('offset', 0);


$options = [
	'type' => 'object',
	'subtype' => 'videos',
	'limit' => 10,
	'annotation_names' => ['views_counter'],
	'annotation_calculation' => 'sum',
	'order_by' => 'annotation_calculation desc',
	'full_view' => false,
];

$content = elgg_list_entities($options);

$title = elgg_echo('videos:mostviewed');

$body = elgg_view_layout('content', array(
	'filter_context' => 'Most Viewed',
	'content' => $content,
	'title' => $title,
	'filter_override' => elgg_view('videos/nav'),
	'sidebar' => elgg_view('videos/sidebar'),
));

echo elgg_view_page($title, $body);
