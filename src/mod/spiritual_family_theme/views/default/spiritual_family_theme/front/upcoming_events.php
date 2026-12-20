<?php

declare(strict_types=1);

?>
<section class="sft-front-section sft-front-events">
	<h2><?= elgg_echo('spiritual_family_theme:front:upcoming_events') ?></h2>
	<?= elgg_list_entities([
		'type' => 'object',
		'subtype' => 'event',
		'limit' => 5,
		'pagination' => false,
		'metadata_name_value_pairs' => [
			['name' => 'start_time', 'value' => time(), 'operand' => '>='],
		],
		'order_by_metadata' => [
			'name' => 'start_time',
			'direction' => 'ASC',
			'as' => 'integer',
		],
		'no_results' => elgg_echo('spiritual_family_theme:front:empty'),
	]) ?>
</section>
