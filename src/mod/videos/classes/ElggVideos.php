<?php

/**
 * Video entity
 *
 * @property string $video_url The URL of the embedded video
 */
class ElggVideos extends \ElggObject {

	const SUBTYPE = 'videos';

	/**
	 * {@inheritdoc}
	 */
	protected function initializeAttributes() {
		parent::initializeAttributes();

		$this->attributes['subtype'] = self::SUBTYPE;
	}
}
