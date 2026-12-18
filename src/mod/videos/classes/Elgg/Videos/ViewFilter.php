<?php

namespace Elgg\Videos;

/**
 * Auto-embeds video links in longtext and plaintext output
 *
 * Replaces the legacy videos_view_filter hook (view, output/longtext and
 * output/plaintext), which Elgg 7 no longer provides.
 */
class ViewFilter {

	/**
	 * Replace video links with embed objects
	 *
	 * @param \Elgg\Event $event 'view', 'output/longtext' or 'output/plaintext'
	 *
	 * @return string
	 */
	public static function filter(\Elgg\Event $event): string {
		$returnvalue = (string) $event->getValue();

		require_once __DIR__ . '/../../../lib/embed_video.php';

		$patterns = [
			'/(((https?:\/\/)?)|(^.\/))(((www.)?)|(^.\/))youtube\.com\/watch[?]v=([^\[\]()<.,\s\n\t\r]+)/i',
			'/(((https?:\/\/)?)|(^.\/))(((www.)?)|(^.\/))youtube\.com\/embed\/([^\[\]()<.,\s\n\t\r]+)/i',
			'/(((https?:\/\/)?)|(^.\/))(((www.)?)|(^.\/))youtu\.be\/([^\[\]()<.,\s\n\t\r]+)/i',
			'/(https?:\/\/)(www\.)?(vimeo\.com\/groups)(.*)(\/videos\/)([0-9]*)/i',
			'/(https?:\/\/)(www\.)?(vimeo.com\/)([0-9]*)/i',
			'/(https?:\/\/)(www\.)?(metacafe\.com\/watch\/)([0-9a-zA-Z_-]*)(\/[0-9a-zA-Z_-]*)(\/)/i',
			'/(https?:\/\/www\.dailymotion\.com\/.*\/)([0-9a-z]*)/i',
		];

		$regex = "/<a[\s]+[^>]*?href[\s]?=[\s\"\']+(.*?)[\"\']+.*?>([^<]+|.*?)?<\/a>/";

		if (preg_match_all($regex, $returnvalue, $matches, PREG_SET_ORDER)) {
			foreach ($matches as $match) {
				foreach ($patterns as $pattern) {
					if (preg_match($pattern, strip_tags($match[2])) > 0) {
						$returnvalue = str_replace($match[0], videoembed_create_embed_object(strip_tags($match[2]), uniqid('videos_embed_'), 350), $returnvalue);
					}
				}
			}
		}

		return $returnvalue;
	}
}
