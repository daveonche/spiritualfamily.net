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
	 * rather than reusing the copy from earlier upgrade steps"
	 */
	public function testRecordDocumentsFreshCaptureProvenance()
	{
		$section = $this->recordSection();

		// The capture source: the live production database, exported via
		// phpMyAdmin (the old host's only access path).
		$this->assertSame(
			1,
			preg_match('/Fresh\s+live\s+production\s+database\s+captured\s+via\s+phpMyAdmin/', $section),
			'The S1.13 record does not state the fresh live production database was captured via phpMyAdmin'
		);

		// The dump artifact with its capture date: the 2026-11-30 filename
		// distinguishes this fresh capture from the reused copy's
		// 2026-11-04 dump (the earlier upgrade steps' source).
		$this->assertSame(
			1,
			preg_match('/sdb-74_hosting_stackcp_net-20261130\.sql\.gz/', $section),
			'The S1.13 record does not name the fresh capture dump with its 2026-11-30 date'
		);

		// The artifact is verified: size recorded and gzip integrity checked.
		$this->assertSame(
			1,
			preg_match('/123M,\s*gzip\s+verified/', $section),
			'The S1.13 record does not record the dump size and gzip verification'
		);

		// The copy is proven fresh, not the reused intermediate: the
		// 2.3-era datalists markers with the explicit not-the-6.3.10
		// statement.
		$this->assertSame(
			1,
			preg_match('/datalists\s+`version=2016092300`\s+\/\s+`installed=1483761119`\s+\(2\.3-era\s+fresh\s+live\s+copy,\s+not\s+the\s+6\.3\.10\s+intermediate\)/', $section),
			'The S1.13 record does not prove the copy is the 2.3-era fresh live copy rather than the reused 6.3.10 intermediate'
		);
	}

	/**
	 * Must Support: "Load the fresh production database copy into the
	 * local environment, replacing the previous local database state"
	 */
	public function testRecordDocumentsLoadReplacingPreviousLocalState()
	{
		$section = $this->recordSection();

		// The previous local state is captured before it is replaced.
		$this->assertSame(
			1,
			preg_match('/local\s+safety\s+dump\s+taken/', $section),
			'The S1.13 record does not record the local safety dump taken before the restore'
		);

		// Scheduled maintenance is stopped for the replacement.
		$this->assertSame(
			1,
			preg_match('/cron\s+stopped/', $section),
			'The S1.13 record does not record cron stopped for the restore'
		);

		// The replacement itself: the previous local database is dropped
		// and recreated, then the dump is imported stripped.
		$this->assertSame(
			1,
			preg_match('/database\s+dropped\s+and\s+recreated,\s+stripped\s+import/', $section),
			'The S1.13 record does not record the drop-and-recreate with the stripped import'
		);

		// The restored schema is verified complete: table count equals the
		// dump's own CREATE TABLE count.
		$this->assertSame(
			1,
			preg_match('/38\s+tables\s+=\s+the\s+dump\'s\s+38\s+`CREATE\s+TABLE`\s+statements/', $section),
			'The S1.13 record does not verify the restored 38 tables against the dump\'s 38 CREATE TABLE statements'
		);

		// The restored site row matches the live production snapshot.
		$this->assertSame(
			1,
			preg_match('/site\s+guid\s+1\s+SpiritualFamily\.Net\s+`https:\/\/spiritualfamily\.net\/`/', $section),
			'The S1.13 record does not verify the restored site row'
		);

		// The restored entity counts, with the live-growth comparison
		// against the previously recorded total (the manual verification's
		// record-counts comparison).
		$this->assertSame(
			1,
			preg_match('/entities\s+object\s+87097\s+\/\s+user\s+1156\s+\/\s+group\s+287\s+\/\s+site\s+1/', $section),
			'The S1.13 record does not record the restored entity-type counts'
		);
		$this->assertSame(
			1,
			preg_match('/total\s+88541\s+vs\s+88330\s+recorded\s+2026-11-04\s+—\s+live\s+growth/', $section),
			'The S1.13 record does not compare the restored total against the previously recorded figure'
		);
	}
}
