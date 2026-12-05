<?php
/**
 * Guard test for the S1.7 Step 3 cron cleanup verification record.
 *
 * Pins the verification record for the garbagecollector cron run: the
 * record must exist and name the plugin, its interval, the trigger
 * endpoint, the seed marker, and the evidence keys.
 */

class CronCleanupVerificationTest extends \PHPUnit\Framework\TestCase
{
	private function recordFile()
	{
		return dirname(dirname(__DIR__)) . '/docs/verification/s1.7-cron-verification.md';
	}

	private function recordContents()
	{
		return file_get_contents($this->recordFile());
	}

	public function testVerificationRecordExists()
	{
		$this->assertFileExists($this->recordFile());
	}

	/**
	 * Machine checkable tokens only: the plugin ID, its interval, the
	 * trigger endpoint and MAC parameter, the seed marker, and the
	 * evidence keys. Prose wording in the narrative record is not
	 * asserted (wording assertions on human only narrative docs break
	 * on any rewording without guarding behavior).
	 */
	public function testRecordPinsMachineCheckableTokens()
	{
		$contents = $this->recordContents();

		$tokens = array(
			'garbagecollector',
			'monthly',
			'/cron/',
			'__elgg_mac',
			's1.7-orphan-seed',
			'cron_latest:',
			'garbagecollector:gc:metastrings',
			'garbagecollector:done',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $contents);
		}
	}
}
