<?php

/**
 * Step 4 tests for Story S1.12 — the official upgrade execution against
 * the verified local database copy.
 *
 * Verifies that docs/deployment/deploy_runbook.md's "Elgg major-version
 * upgrade sequence (S1.12 record)" section records the official upgrade
 * routine executed against the verified local copy (pre-upgrade state
 * checked against the recorded 4 → 5 end state), completing with no
 * fatal error and no remaining pending upgrades, and that the
 * remediation outcome is recorded — zero remediation required, none
 * skipped or failed, with the elggjr_migrations delta exactly matching
 * the shipped migration files of the installed 6.3.10 core (the stated
 * figure re-derived against the vendored core, so a record citing a
 * count the core does not ship fails).
 *
 * Coverage-audit evidence: a repo-wide search over src/tests/ for the
 * Step 4 record keywords (S1.12 Step 4, pending upgrade, remediation,
 * upgrade.php) returned no matches; the ten enumerated candidate suites
 * each guard other stories' artifacts — this suite covers that gap.
 *
 * The live upgrade run itself is manual verification scope (see
 * docs/analysis/S1.12-story-steps.md Step 4); these tests assert the
 * recorded artifact only.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class UpgradeExecutionRecordTest extends \PHPUnit\Framework\TestCase
{
	private function recordFile()
	{
		return dirname(dirname(__DIR__)) . '/docs/deployment/deploy_runbook.md';
	}

	/**
	 * The "## Elgg major-version upgrade sequence (S1.12 record)" section
	 * of the runbook — the Step 4 record, from its heading to the next
	 * top-level heading. Scoping keeps every assertion reading only the
	 * S1.12 record: the S1.9–S1.11 records above it and the Run log below
	 * it must never double-match.
	 */
	private function recordSection()
	{
		$file = $this->recordFile();
		$this->assertFileExists($file);
		$doc = file_get_contents($file);

		$this->assertSame(
			1,
			preg_match('/^## Elgg major-version upgrade sequence \(S1\.12 record\)$(.*?)(?=^## |\z)/ms', $doc, $match),
			'Expected exactly one "## Elgg major-version upgrade sequence (S1.12 record)" section in the runbook'
		);

		return $match[1];
	}

	/**
	 * The number of shipped migration files in the installed core — the
	 * figure the record's elggjr_migrations delta must match, re-derived
	 * from the vendored 6.3.10 core itself (CronScheduleCoverageTest's
	 * vendored-core reader pattern).
	 */
	private function shippedMigrationFileCount()
	{
		$dir = dirname(__DIR__) . '/vendor/elgg/elgg/engine/schema/migrations';
		$this->assertTrue(
			is_dir($dir),
			'Vendored core migrations directory missing at ' . $dir
		);

		$files = glob($dir . '/*.php');
		$this->assertNotFalse($files, 'Vendored core migrations directory is not readable');
		$count = count($files);
		$this->assertGreaterThan(0, $count, 'No shipped migration files found in the vendored core');

		return $count;
	}

	/**
	 * Must Support: "The verified local copy of the production database
	 * upgraded with the official upgrade tooling"
	 *
	 * Manual Verification: "The upgrade tooling completes without fatal
	 * errors" + "The upgraded database reports the expected version
	 * markers and an empty pending-migrations list" — asserted as
	 * recorded-artifact guards.
	 */
	public function testRecordDocumentsOfficialRoutineAgainstVerifiedLocalCopy()
	{
		$section = $this->recordSection();

		// The official routine, run in the browser — the reproducible path
		// this stack records (the CLI alternative was ruled out at S1.9)
		$this->assertSame(
			1,
			preg_match('/official\s+routine\s+ran\s+in\s+the\s+browser/', $section),
			'The S1.12 record does not state the official upgrade routine ran in the browser'
		);

		// Against the verified local copy reused since S1.11
		$this->assertSame(
			1,
			preg_match('/against\s+the\s+verified\s+local\s+copy\s+reused\s+since\s+S1\.11/', $section),
			'The S1.12 record does not state the upgrade ran against the verified local copy reused since S1.11'
		);

		// Pre-upgrade state verified against the recorded 4 → 5 end state
		$this->assertSame(
			1,
			preg_match('/pre-upgrade\s+state\s+verified\s+against\s+the\s+recorded\s+4\s+→\s+5\s+end\s+state/', $section),
			'The S1.12 record does not state the pre-upgrade state was verified against the recorded 4 → 5 end state'
		);

		// Manual Verification: "The upgrade tooling completes without fatal errors"
		$this->assertSame(
			1,
			preg_match('/completed\s+with\s+no\s+fatal\s+error/', $section),
			'The S1.12 record does not state the routine completed with no fatal error'
		);

		// Manual Verification: "an empty pending-migrations list"
		$this->assertSame(
			1,
			preg_match('/no\s+remaining\s+pending\s+upgrades/', $section),
			'The S1.12 record does not state there were no remaining pending upgrades'
		);
	}

	/**
	 * Must Support: "Any failed or skipped migration remediated, with each
	 * remediation recorded"
	 */
	public function testRecordDocumentsRemediationOutcomeAndMigrationFigures()
	{
		$section = $this->recordSection();

		// The remediation outcome is recorded: zero remediation required
		$this->assertSame(
			1,
			preg_match('/Local\s+upgrade\s+run\s+—\s+zero\s+remediation/', $section),
			'The S1.12 record does not carry the zero-remediation outcome heading'
		);
		$this->assertSame(
			1,
			preg_match('/no\s+remediation\s+was\s+required/', $section),
			'The S1.12 record does not state that no remediation was required'
		);

		// The migrations-table delta is recorded
		$this->assertSame(
			1,
			preg_match('/`elggjr_migrations`\s+54\s+→\s+57/', $section),
			'The S1.12 record does not record the elggjr_migrations 54 → 57 delta'
		);

		// The stated shipped-files figure must match the installed core —
		// re-derived from the vendored 6.3.10 core, so a record citing a
		// count the core does not ship fails
		$this->assertSame(
			1,
			preg_match('/exactly\s+matching\s+the\s+(\d+)\s+shipped\s+migration\s+files/', $section, $stated),
			'The S1.12 record does not state the shipped migration files figure'
		);
		$this->assertSame(
			$this->shippedMigrationFileCount(),
			(int)$stated[1],
			'The recorded shipped-migration-files figure does not match the installed core'
		);

		// None skipped or failed
		$this->assertSame(
			1,
			preg_match('/three\s+applied,\s+none\s+skipped\s+or\s+failed/', $section),
			'The S1.12 record does not state the applied migrations were none skipped or failed'
		);
	}
}
