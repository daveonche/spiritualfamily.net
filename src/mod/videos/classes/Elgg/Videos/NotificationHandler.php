<?php

namespace Elgg\Videos;

use Elgg\Notifications\NotificationEventHandler;

/**
 * Notification handler for new videos
 *
 * Replaces the legacy videos_notify_message hook (notify:entity:message),
 * which Elgg 7 no longer provides.
 */
class NotificationHandler extends NotificationEventHandler {

	/**
	 * {@inheritdoc}
	 */
	protected function getNotificationSubject(\ElggUser $recipient, string $method): string {
		return elgg_echo('videos:new');
	}

	/**
	 * {@inheritdoc}
	 */
	protected function getNotificationBody(\ElggUser $recipient, string $method): string {
		$entity = $this->event->getObject();
		$owner = $entity->getOwnerEntity();

		$title = (string) $entity->title;
		$description = (string) $entity->description;
		$url = $entity->getURL();

		if ($method === 'sms') {
			return $owner->getDisplayName() . ' ' . elgg_echo('videos:via') . ': ' . $url . ' (' . $title . ')';
		}

		return $owner->getDisplayName() . ' ' . elgg_echo('videos:via') . ': ' . $title . "\n\n" . $description . "\n\n" . $url;
	}
}
