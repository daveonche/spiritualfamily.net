<?php

/**
 * Guard test for the S1.7 Step 4 verification record: the account-validation
 * notification task must be verified end-to-end through the trigger path the
 * pinned core actually provides, with the no-cron-handler finding and the
 * per-upgrade re-check duty documented.
 */
class CronValidationVerificationTest extends \PHPUnit\Framework\TestCase
{
	private function recordFile()
	{
		return dirname(dirname(__DIR__)) . '/docs/verification/s1.7-uservalidation-verification.md';
	}

	private function recordContents()
	{
		$contents = file_get_contents($this->recordFile());
		$this->assertNotFalse(
			$contents,
			'S1.7 Step 4 verification record is missing at ' . $this->recordFile()
		);
		return $contents;
	}

	/**
	 * Machine checkable tokens only: the core hook names the finding
	 * covers, the notification API function, the verification tool, the
	 * signed link URL shape, and the analysis doc path. Prose wording in
	 * the narrative record is not asserted.
	 */
	public function testRecordPinsMachineCheckableTokens()
	{
		$contents = $this->recordContents();

		$tokens = array(
			'uservalidationbyemail_disable_new_user',
			'uservalidationbyemail_check_manual_login',
			'uservalidationbyemail_request_validation',
			'notify_user',
			'MailHog',
			'uservalidationbyemail/confirm?u=',
			'docs/analysis/S1.7-story-steps.md',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $contents);
		}
	}
}
