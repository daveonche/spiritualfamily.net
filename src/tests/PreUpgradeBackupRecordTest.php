<?php

/**
 * Step 6 tests for Story S1.13: the pre-upgrade production database
 * backup.
 *
 * Verifies that docs/deployment/deploy_runbook.md's "Elgg major-version
 * upgrade sequence (S1.13 record)" section records the Step 6 backup:
 * the VPS dbm container capture (mariadb-dump --single-transaction
 * piped to gzip) with its artifact name, size, and DUMP_OK marker, the
 * gzip verification, the ~/sfn-backups/ placement outside the
 * repository, and the restorability check into the scratch backup_verify
 * database with its IMPORT_OK marker and the 31 = 31 tables figure.
 *
 * Coverage-audit evidence: a repo-wide search over src/tests/ for the
 * Step 6 backup tokens (git --no-pager grep -l -iE '3bb9f63d6|
 * sfn-elgg-20261201T194819|backup_verify|DUMP_OK|IMPORT_OK|pre-upgrade
 * (production )?(database )?backup' -- src/tests/) returned no matches;
 * every S1.13-reading suite guards another step's artifact
 * (FreshRestoreRecordTest the Step 2 restore, SequentialMigrationRecordTest
 * the Step 3 hops, BaselineUpgradeTargetPinTest the Step 1 pin,
 * AppPhpExtensionsTest the Step 7 ini dedup) and the S1.12 suites scope
 * to the S1.12 record. No suite reads the S1.13 Step 6 bullet; this
 * suite covers that gap.
 *
 * The live backup capture and restorability check are manual
 * verification scope (see docs/analysis/S1.13-story-steps.md Step 6);
 * these tests assert the recorded artifact only.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class PreUpgradeBackupRecordTest extends \PHPUnit\Framework\TestCase
{
	private function recordFile()
	{
		return dirname(dirname(__DIR__)) . '/docs/deployment/deploy_runbook.md';
	}

	/**
	 * The "## Elgg major-version upgrade sequence (S1.13 record)" section
	 * of the runbook: the Step 6 record's section, from its heading to
	 * the next top-level heading. Scoping keeps every assertion reading
	 * only the S1.13 record; the S1.9–S1.12 records above it and the Run
	 * log below it must never double-match.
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
	 * Must Support: "Capture a complete backup of the live production
	 * database immediately before the production upgrade begins"
	 *
	 * Machine checkable tokens only: the recording commit, the capture
	 * command, the artifact name and size, the DUMP_OK marker, and the
	 * placement outside the repository. Prose wording in the narrative
	 * record is not asserted.
	 */
	public function testRecordPinsBackupArtifactIdentifiers()
	{
		$section = $this->recordSection();

		$tokens = array(
			'3bb9f63d6', 'mariadb-dump --single-transaction',
			'sfn-elgg-20261201T194819.sql.gz', '96M', 'DUMP_OK',
			'~/sfn-backups/',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $section);
		}

		// Strict order: the Step 6 backup bullet precedes the Step 7
		// deploy bullet, so the record documents the backup before the
		// deploy it gates.
		$backupPosition = strpos($section, 'Step 6 pre-upgrade production backup');
		$deployPosition = strpos($section, 'Step 7 production deploy');
		$this->assertNotFalse($backupPosition, 'Step 6 backup bullet not found in the S1.13 record');
		$this->assertNotFalse($deployPosition, 'Step 7 deploy bullet not found in the S1.13 record');
		$this->assertGreaterThan(
			$backupPosition,
			$deployPosition,
			'The S1.13 record does not document the backup before the deploy it gates'
		);

		// The placement claim, wrap-tolerant: the record wraps the line
		// between the path and the claim, so a same-line token cannot
		// match it.
		$this->assertSame(
			1,
			preg_match('/`~\/sfn-backups\/`\s+outside the repository/', $section),
			'The S1.13 record does not record the backup artifact stored outside the repository'
		);
	}

	/**
	 * Must Support: "Verify the backup artifact is non-empty and
	 * restorable before proceeding"
	 *
	 * Gap-scoped: the artifact identifiers are Test 1's coverage; this
	 * test pins the restorability check's recorded markers and figures
	 * only (identifiers and figures; the narrative prose is not
	 * asserted).
	 */
	public function testRecordPinsRestorabilityCheckFigures()
	{
		$section = $this->recordSection();

		$tokens = array(
			'backup_verify', 'IMPORT_OK',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $section);
		}

		// The gzip integrity check, anchored to the DUMP_OK capture
		// marker; the Step 2 bullet's own gzip verification wording
		// cannot satisfy this match. Wrap-tolerant: the record wraps the
		// line between the marker's duration and the gzip verdict.
		$this->assertSame(
			1,
			preg_match('/DUMP_OK\s+real\s+[\d.]+s\),\s+gzip\s+verified/', $section),
			'The S1.13 record does not record the Step 6 gzip verification'
		);

		// The restorability equality and its derivation (figures only):
		// the restored scratch table count equals the dump's CREATE TABLE
		// count.
		$this->assertSame(
			1,
			preg_match('/31\s*=\s*31\s+tables\s+\(dump\s+`CREATE TABLE`/', $section),
			'The S1.13 record does not record the 31 = 31 tables restorability figure'
		);
	}
}
