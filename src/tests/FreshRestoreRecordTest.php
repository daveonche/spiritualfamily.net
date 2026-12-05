<?php

/**
 * Step 2 tests for Story S1.13 — the fresh production database capture
 * and local restoration.
 *
 * Verifies that docs/deployment/deploy_runbook.md's "Elgg major-version
 * upgrade sequence (S1.13 record)" section records the Step 2 fresh
 * restore: the fresh live production database capture with its
 * provenance (phpMyAdmin source, the 2026-11-30 dump name, gzip
 * verification, and the 2.3-era datalists proving the copy is the fresh
 * live production database rather than the reused copy from earlier
 * upgrade steps), and the load into the local environment replacing the
 * previous local database state (safety dump, cron stopped,
 * drop-and-recreate, stripped import, verification figures).
 *
 * Coverage-audit evidence: a repo-wide search over src/tests/ for the
 * Step 2 record keywords (fresh, restore, 20261130, 87097, 88541,
 * S1\.13) returned ten files; every hit was read. The two S1.13-reading
 * suites guard other steps' artifacts (BaselineUpgradeTargetPinTest the
 * Step 1 resolution record, AppPhpExtensionsTest the Step 7 ini dedup);
 * the remaining hits guard non-S1.13 artifacts. No suite reads the
 * S1.13 Step 2 record — this suite covers that gap.
 *
 * The live capture and restore are manual verification scope (see
 * docs/analysis/S1.13-story-steps.md Step 2); these tests assert the
 * recorded artifact only.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class FreshRestoreRecordTest extends \PHPUnit\Framework\TestCase
{
	private function recordFile()
	{
		return dirname(dirname(__DIR__)) . '/docs/deployment/deploy_runbook.md';
	}

	/**
	 * The "## Elgg major-version upgrade sequence (S1.13 record)" section
	 * of the runbook — the Step 2 record, from its heading to the next
	 * top-level heading. Scoping keeps every assertion reading only the
	 * S1.13 record: the S1.9–S1.12 records above it and the Run log below
	 * it must never double-match.
	 */
	private function recordSection()
	{
		$file = $this->recordFile();
		$this->assertFileExists($file);
		$doc = file_get_contents($file);

		$this->assertSame(
			1,
			preg_match('/^## Elgg major-version upgrade sequence \(S1\.13 record\)$(.*?)(?=^## |\z)/ms', $doc, $match),
			'Expected exactly one "## Elgg major-version upgrade sequence (S1.13 record)" section in the runbook'
		);

		return $match[1];
	}

	/**
	 * Must Support: "Obtain a fresh copy of the live production database
	 * rather than reusing the copy from earlier upgrade steps" + "Load
	 * the fresh production database copy into the local environment,
	 * replacing the previous local database state"
	 *
	 * Machine checkable tokens only: the capture artifact and its size,
	 * the 2.3-era datalists markers proving the copy is the fresh live
	 * production database, the restored site identity, and the restored
	 * figures with the previously recorded comparison. Prose wording in
	 * the narrative record is not asserted.
	 */
	public function testRecordPinsMachineCheckableTokens()
	{
		$contents = $this->recordSection();

		$tokens = array(
			'phpMyAdmin', 'sdb-74_hosting_stackcp_net-20261130.sql.gz',
			'123M', 'datalists', 'version=2016092300',
			'installed=1483761119', 'CREATE TABLE',
			'SpiritualFamily.Net', 'spiritualfamily.net',
			'87097', '88541', '88330', '2026-11-04', '1156', '287',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $contents);
		}
	}

}
