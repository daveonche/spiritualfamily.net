<?php

declare(strict_types=1);

$teasers = [
	'campaigns' => 'campaigns',
	'galleries' => 'photos',
	'videos' => 'videos',
];

?>
<section class="sft-front-section sft-front-teasers">
	<h2><?= elgg_echo('spiritual_family_theme:front:teasers') ?></h2>
	<ul class="sft-front-teasers-list">
		<?php foreach ($teasers as $key => $route) { ?>
			<li class="sft-front-teaser sft-front-teaser-<?= $key ?>">
				<?= elgg_view('output/url', [
					'href' => elgg_normalize_url($route),
					'text' => elgg_echo("spiritual_family_theme:front:teasers:{$key}"),
				]) ?>
			</li>
		<?php } ?>
	</ul>
</section>
