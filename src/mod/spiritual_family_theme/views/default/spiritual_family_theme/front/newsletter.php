<?php

declare(strict_types=1);

?>
<section class="sft-front-section sft-front-newsletter">
	<h2><?= elgg_echo('spiritual_family_theme:front:newsletter') ?></h2>
	<p><?= elgg_echo('spiritual_family_theme:front:newsletter:description') ?></p>
	<?= elgg_view('output/url', [
		'href' => elgg_normalize_url('newsletter'),
		'text' => elgg_echo('spiritual_family_theme:front:newsletter'),
		'class' => 'elgg-button elgg-button-submit',
	]) ?>
</section>
