<?php

declare(strict_types=1);

?>
<section class="sft-front-section sft-front-pages">
	<h2><?= elgg_echo('spiritual_family_theme:front:latest_pages') ?></h2>
	<?= elgg_list_entities([
		'type' => 'object',
		'subtype' => 'page',
		'limit' => 5,
		'pagination' => false,
		'no_results' => elgg_echo('spiritual_family_theme:front:empty'),
	]) ?>
</section>
