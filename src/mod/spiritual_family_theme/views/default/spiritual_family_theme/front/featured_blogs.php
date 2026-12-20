<?php

declare(strict_types=1);

?>
<section class="sft-front-section sft-front-blogs">
	<h2><?= elgg_echo('spiritual_family_theme:front:featured_blogs') ?></h2>
	<?= elgg_list_entities([
		'type' => 'object',
		'subtype' => 'blog',
		'limit' => 3,
		'pagination' => false,
		'no_results' => elgg_echo('spiritual_family_theme:front:empty'),
	]) ?>
</section>
