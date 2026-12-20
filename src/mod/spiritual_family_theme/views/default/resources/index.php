<?php

declare(strict_types=1);

$content = '';

if (!elgg_is_logged_in()) {
	if (elgg_get_config('allow_registration')) {
		$content .= elgg_view_form('register', [
			'ajax' => true,
			'sticky_enabled' => true,
			'sticky_ignored_fields' => [
				'password',
				'password2',
			],
		]);
	} else {
		$content .= elgg_view_form('login', ['ajax' => true]);
	}
}

foreach (['hero', 'featured_blogs', 'latest_pages', 'upcoming_events', 'newsletter', 'teasers'] as $section) {
	$content .= elgg_view("spiritual_family_theme/front/{$section}");
}

echo elgg_view_page(elgg_echo('spiritual_family_theme:front:title'), [
	'content' => $content,
	'filter_id' => 'index',
]);
