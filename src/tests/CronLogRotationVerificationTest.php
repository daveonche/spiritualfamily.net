<?php
/**
 * Guard test for the S1.7 Step 5 log rotation verification record.
 *
 * Pins the verification record for the scheduled-task output log
 * rotation: the record must exist and name the rotation script, its
 * daily schedule, the copy-truncate mechanism, the retention seed, and
 * the observed evidence.
 */

class CronLogRotationVerificationTest extends \PHPUnit\Framework\TestCase
{
	private function recordFile()
	{
		return dirname(dirname(__DIR__)) . '/docs/verification/s1.7-logrotation-verification.md';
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
	 * Machine checkable tokens only: the rotation script, its daily
	 * schedule, the rotated log path, the retention seed archive, the
	 * observed archive, and the volume. Mechanism prose (copy-truncate,
	 * gzip) is not asserted.
	 */
	public function testRecordPinsMachineCheckableTokens()
	{
		$contents = $this->recordContents();

		$tokens = array(
			'rotate-cron-log.sh',
			'30 0 * * *',
			'app-cron.log',
			'20200101-000000',
			'20261026-030538',
			'fs-cronlog',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $contents);
		}
	}
}
