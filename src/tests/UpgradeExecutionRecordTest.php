<?php

/**
 * Step 4 tests for Story S1.12 — the official upgrade execution against
 * the verified local database copy.
 *
 * Verifies that docs/deployment/deploy_runbook.md's "Elgg major-version
 * upgrade sequence (S1.12 record)" section pins the machine-checkable
 * record tokens and figures: the verified-copy provenance story
 * reference, the elggjr_migrations delta, and the shipped migration
 * files figure of the hop's 6.3.10 core (the figure was re-derived
 * against the vendored core while 6.3.10 was installed; the vendored
 * tree has since moved to the S1.13 pin, so the historical figure is
 * pinned as a constant rather than re-derived). Prose wording in the
 * narrative record is not asserted.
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
	/**
	 * The shipped-migration-files figure the S1.12 record states. It was
	 * re-derived against the vendored 6.3.10 core while that core was
	 * installed (Story S1.12 Step 4); the vendored tree has since moved
	 * to the S1.13 pin (7.1.4 — 58 files), so the historical figure is
	 * pinned here instead of re-derived: the record documents the 5 → 6
	 * hop, not the currently vendored core.
	 */
	const RECORD_SHIPPED_MIGRATION_FILES = 57;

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
	 * Must Support: "The verified local copy of the production database
	 * upgraded with the official upgrade tooling" + "Any failed or
	 * skipped migration remediated, with each remediation recorded"
	 *
	 * Machine checkable tokens and figures only: the verified-copy
	 * provenance story reference, the migrations-table delta, and the
	 * shipped-migration-files figure pinned against the recorded hop
	 * core. Prose wording in the narrative record is not asserted.
	 */
	public function testRecordPinsMachineCheckableTokens()
	{
		$section = $this->recordSection();

		$tokens = array(
			'S1.11',
			'elggjr_migrations',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $section);
		}

		// The migrations-table delta (figures only)
		$this->assertSame(
			1,
			preg_match('/54\s+→\s+57/', $section),
			'The S1.12 record does not record the elggjr_migrations 54 → 57 delta'
		);

		// The stated shipped-files figure matches the recorded hop core
		// (pinned constant; re-derived against 6.3.10 at S1.12 Step 4)
		$this->assertSame(
			1,
			preg_match('/' . self::RECORD_SHIPPED_MIGRATION_FILES . '\s+shipped\s+migration\s+files/', $section),
			'The S1.12 record does not state the recorded shipped-migration-files figure'
		);
	}

}
