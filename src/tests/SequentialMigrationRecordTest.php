<?php

/**
 * Step 3 tests for Story S1.13 — the sequential data migration
 * execution against the fresh local database.
 *
 * Verifies that docs/deployment/deploy_runbook.md's "Elgg major-version
 * upgrade sequence (S1.13 record)" section records the Step 3 run: the
 * sequential chain re-run in full across the five hops (2.3.17 →
 * 3.3.25 → 4.3.10 → 5.1.12 → 6.3.10 → 7.1.4) against the fresh local
 * copy restored in Step 2, each hop's completion figures, and every
 * recorded blocker with its resolution — no unresolved errors.
 *
 * Coverage-audit evidence: a repo-wide search over src/tests/ for the
 * Step 3 record keywords (grep -rlE 'S1\.13|sequential|upgrade\.php|
 * hop [0-9]|hops' src/tests/) returned eight files; every hit was
 * read. The two S1.12 runbook suites scope their regexes to the S1.12
 * record only (UpgradeRunbookHopRecordTest, UpgradeExecutionRecordTest)
 * and FreshRestoreRecordTest asserts the same S1.13 section's Step 2
 * restore figures only — no suite reads the S1.13 hop bullets; this
 * suite covers that gap and never re-asserts the Step 2 figures.
 *
 * The live upgrade runs are manual verification scope (see
 * docs/analysis/S1.13-story-steps.md Step 3); these tests assert the
 * recorded artifact only.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class SequentialMigrationRecordTest extends \PHPUnit\Framework\TestCase
{
	private function recordFile()
	{
		return dirname(dirname(__DIR__)) . '/docs/deployment/deploy_runbook.md';
	}

	/**
	 * The "## Elgg major-version upgrade sequence (S1.13 record)" section
	 * of the runbook — the Step 3 record, from its heading to the next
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
	 * Must Support: "Execute the official platform upgrade procedure
	 * sequentially from the live production version through the final
	 * target platform version against the fresh local database copy"
	 */
	public function testRecordDocumentsSequentialChainAcrossFiveHops()
	{
		$section = $this->recordSection();

		// The run is against the fresh local copy from Step 2, not the
		// reused intermediate copy.
		$this->assertSame(
			1,
			preg_match('/the\s+fresh\s+production\s+restore\s+replaced\s+the\s+reused\s+copy\s+with\s+current\s+live\s+data/', $section),
			'The S1.13 record does not state the fresh production restore replaced the reused copy'
		);

		// The chain re-ran in full: all five transitions, five hops.
		$this->assertSame(
			1,
			preg_match('/the\s+sequential\s+chain\s+re-ran\s+in\s+full\s+\(2\.3\.17\s+→\s+3\.3\.25\s+→\s+4\.3\.10\s+→\s+5\.1\.12\s+→\s+6\.3\.10\s+→\s+7\.1\.4,\s+five\s+hops\)/', $section),
			'The S1.13 record does not state the sequential chain re-ran in full across the five hops'
		);

		// Each hop bullet with its transition and swap pin where recorded
		// (wrap-tolerant: the record's markdown line wraps sit between
		// these tokens).
		$this->assertSame(
			1,
			preg_match('/Hop 1\s+\(2\.3\.17\s+→\s+3\.3\.25,\s+swap\s+pin\s+`b84b6e1`/', $section),
			'The S1.13 record does not carry the Hop 1 bullet (2.3.17 to 3.3.25, swap pin b84b6e1)'
		);
		$this->assertSame(
			1,
			preg_match('/Hop 2\s+\(3\.3\.25\s+→\s+4\.3\.10,\s+swap\s+pin\s+`1eca8db2`/', $section),
			'The S1.13 record does not carry the Hop 2 bullet (3.3.25 to 4.3.10, swap pin 1eca8db2)'
		);
		$this->assertSame(
			1,
			preg_match('/Hop 3\s+\(commit\s+`816202ec3`\)\.\*\*\s+4\.3\.10\s+→\s+5\.1\.12\s+\(swap\s+pin\s+`87b34fe9`/', $section),
			'The S1.13 record does not carry the Hop 3 bullet (4.3.10 to 5.1.12, swap pin 87b34fe9)'
		);
		$this->assertSame(
			1,
			preg_match('/Hop 4\s+\(commit\s+`6c4cf3b0e`\)\.\*\*\s+5\.1\.12\s+→\s+6\.3\.10/', $section),
			'The S1.13 record does not carry the Hop 4 bullet (5.1.12 to 6.3.10)'
		);
		$this->assertSame(
			1,
			preg_match('/Hop 5\s+—\s+the\s+ELGG_DEBUG_LEVEL\s+blocker\s+\(commit\s+`64681d0bc`\)/', $section),
			'The S1.13 record does not carry the Hop 5 bullet (commit 64681d0bc)'
		);

		// Strict order: the five hop bullets appear at increasing
		// positions, so the record documents the hops in execution order.
		$positions = array(
			strpos($section, 'Hop 1 ('),
			strpos($section, 'Hop 2 ('),
			strpos($section, 'Hop 3 ('),
			strpos($section, 'Hop 4 ('),
			strpos($section, 'Hop 5 '),
		);
		foreach ($positions as $index => $position) {
			$this->assertNotFalse($position, 'Hop bullet ' . ($index + 1) . ' not found in the S1.13 record');
			if ($index > 0) {
				$this->assertGreaterThan(
					$positions[$index - 1],
					$position,
					'Hop bullets are not in strict execution order in the S1.13 record'
				);
			}
		}

		// The completion bullet: the chain executed locally and in
		// production on the pinned runtime.
		$this->assertSame(
			1,
			preg_match('/The\s+five-hop\s+chain\s+2\.3\.17\s+→\s+3\.3\.25\s+→\s+4\.3\.10\s+→\s+5\.1\.12\s+→\s+6\.3\.10\s+→\s+7\.1\.4\s+is\s+executed\s+locally\s+and\s+in\s+production\s+on\s+PHP\s+8\.5\.13/', $section),
			'The S1.13 record does not state the five-hop chain is executed locally and in production on PHP 8.5.13'
		);
	}

	/**
	 * Must Support: "Complete every required data and schema migration
	 * step without unresolved errors"
	 *
	 * Gap-scoped: the blockers and their resolutions are Test 3's
	 * coverage; this test asserts the per-hop completion figures only.
	 */
	public function testRecordDocumentsPerHopCompletionFigures()
	{
		$section = $this->recordSection();

		// Hop 1: the rerun completed the doctrine migrations.
		$this->assertSame(
			1,
			preg_match('/the\s+rerun\s+completed\s+doctrine\s+migrations\s+44\/44/', $section),
			'The S1.13 record does not record the Hop 1 rerun completing doctrine migrations 44/44'
		);

		// Hop 1: the pending list is empty after the run.
		$this->assertSame(
			1,
			preg_match('/pending\s+list\s+empty/', $section),
			'The S1.13 record does not record the Hop 1 pending list empty'
		);

		// Hop 1: entity preservation and the schema delta against the
		// recorded migration list.
		$this->assertSame(
			1,
			preg_match('/entities\s+88541\s+→\s+88554\s+\(objects\s+\+13,\s+zero\s+loss\)/', $section),
			'The S1.13 record does not record the Hop 1 entity delta with zero loss'
		);
		$this->assertSame(
			1,
			preg_match('/tables\s+38\s+→\s+32\s+\(8\s+dropped\s+=\s+recorded\s+migration\s+list\)/', $section),
			'The S1.13 record does not record the Hop 1 table delta against the recorded migration list'
		);

		// Hop 2: the async backfill completed.
		$this->assertSame(
			1,
			preg_match('/completed\s+including\s+the\s+subscribers\s+backfill\s+async\s+\(51016\s+items\)/', $section),
			'The S1.13 record does not record the Hop 2 subscribers backfill async completing'
		);

		// Hop 2: migrations figure and entity growth with zero loss.
		$this->assertSame(
			1,
			preg_match('/migrations\s+52,\s+entities\s+88554\s+→\s+88559/', $section),
			'The S1.13 record does not record the Hop 2 migrations figure with its entity delta'
		);
		$this->assertSame(
			1,
			preg_match('/\(objects\s+\+5,\s+zero\s+loss\)/', $section),
			'The S1.13 record does not record the Hop 2 entity growth with zero loss'
		);

		// Hop 3: migrations delta matching the shipped files and the
		// entity growth figure.
		$this->assertSame(
			1,
			preg_match('/migrations\s+52\s+→\s+54\s+=\s+shipped\s+files/', $section),
			'The S1.13 record does not record the Hop 3 migrations delta matching the shipped files'
		);
		$this->assertSame(
			1,
			preg_match('/entities\s+object\s+87105\s+→\s+87106\s+\(\+1\s+run\s+growth\)/', $section),
			'The S1.13 record does not record the Hop 3 entity growth figure'
		);
		$this->assertSame(
			1,
			preg_match('/Swap-back\s+green/', $section),
			'The S1.13 record does not record the Hop 3 swap-back green'
		);

		// Hop 4: verified clean against the recorded 5 → 6 expectation.
		$this->assertSame(
			1,
			preg_match('/no\s+schema\s+delta\s+\(31\s+→\s+31\s+tables\)/', $section),
			'The S1.13 record does not record the Hop 4 no-schema-delta result'
		);
		$this->assertSame(
			1,
			preg_match('/migrations\s+54\s+→\s+57\s+=\s+shipped\s+files/', $section),
			'The S1.13 record does not record the Hop 4 migrations delta matching the shipped files'
		);

		// Hop 5: the final hop's completion at the 7.1.4 target.
		$this->assertSame(
			1,
			preg_match('/migrations\s+57\s+→\s+58\s+=\s+shipped\s+files,\s+none\s+pending/', $section),
			'The S1.13 record does not record the Hop 5 migrations delta with none pending'
		);
		$this->assertSame(
			1,
			preg_match('/schema\s+31\s+→\s+31\s+\(no\s+6\s+→\s+7\s+delta\)/', $section),
			'The S1.13 record does not record the Hop 5 schema end state with no 6 → 7 delta'
		);
		$this->assertSame(
			1,
			preg_match('/entities\s+object\s+87111\s+→\s+87112,\s+user\s+1156\s+\/\s+group\s+287\s+\/\s+site\s+1\s+unchanged\s+\(zero\s+loss\)/', $section),
			'The S1.13 record does not record the Hop 5 entity counts with zero loss'
		);
		$this->assertSame(
			1,
			preg_match('/post-rerun\s+log\s+windows\s+0\s+fatal\s+\/\s+0\s+critical\s+\/\s+0\s+error\s+\/\s+0\s+deprecation/', $section),
			'The S1.13 record does not record the Hop 5 clean post-rerun log windows'
		);
	}

	/**
	 * Must Support: "Complete every required data and schema migration
	 * step without unresolved errors"
	 *
	 * Gap-scoped: the per-hop completion figures are Test 2's coverage
	 * and the chain record is Test 1's; neither is re-asserted here.
	 * This test pairs every recorded blocker with its resolution, so no
	 * error is left unresolved (the developer note: "Record any
	 * migration warnings or blockers encountered so they can be
	 * addressed before production deployment").
	 */
	public function testRecordDocumentsBlockersWithResolutions()
	{
		$section = $this->recordSection();

		// Hop 1: the first run's fatal is recorded with its cause.
		$this->assertSame(
			1,
			preg_match('/the\s+first\s+`upgrade\.php`\s+run\s+fataled\s+at\s+the\s+Locator\s+ElggUpgrade\s+insert\s+\(subtype\s+int\(11\),\s+error\s+1366\)\s+before\s+the\s+schema\s+phase/', $section),
			'The S1.13 record does not record the Hop 1 first-run fatal at the Locator ElggUpgrade insert'
		);

		// Hop 1 resolution outcome: the rerun's subtype fix.
		$this->assertSame(
			1,
			preg_match('/\(subtype\s+→\s+varchar\(252\)\)/', $section),
			'The S1.13 record does not record the Hop 1 subtype resolution to varchar(252)'
		);

		// Hop 1: the charset async upgrade failure is recorded.
		$this->assertSame(
			1,
			preg_match('/the\s+charset\s+async\s+upgrade\s+failed\s+with\s+the\s+recorded\s+`innodb_large_prefix`\s+1193/', $section),
			'The S1.13 record does not record the Hop 1 charset async upgrade failure with innodb_large_prefix 1193'
		);

		// Hop 1 resolution: the staged scratch SQL remediation.
		$this->assertSame(
			1,
			preg_match('/remediated\s+with\s+the\s+staged\s+`8a5e563`\s+scratch\s+SQL\s+\(all\s+16\s+targets\s+`utf8mb4_general_ci`\)/', $section),
			'The S1.13 record does not record the Hop 1 remediation with the staged 8a5e563 scratch SQL'
		);

		// Hop 2: the error storm is recorded as classified, not chased.
		$this->assertSame(
			1,
			preg_match('/ELGG\.ERROR\s+storm\s+classified\s+\(S1\.4-dropped\/disabled\s+plugin\s+entities\s+vs\s+absent\s+mod\s+dirs\),\s+bounded,\s+not\s+chased/', $section),
			'The S1.13 record does not record the Hop 2 error storm as classified, bounded, not chased'
		);

		// Hop 3: the carry-forward ghost re-fire, classified not chased.
		$this->assertSame(
			1,
			preg_match('/7\s+ELGG\.ERROR\s+all\s+`embed`\s+guid\s+11\s+—\s+the\s+S1\.11\s+carry-forward\s+ghost\s+re-fire,\s+classified\s+not\s+chased/', $section),
			'The S1.13 record does not record the Hop 3 embed ghost re-fire as classified not chased'
		);

		// Hop 5: the boot-wide fatal is recorded with its shape.
		$this->assertSame(
			1,
			preg_match('/`\/upgrade\.php`\s+returned\s+HTTP\s+500\s+boot-wide:\s+4x\s+PHP\s+Fatal/', $section),
			'The S1.13 record does not record the Hop 5 boot-wide HTTP 500 fatal'
		);
		$this->assertSame(
			1,
			preg_match('/Using\s+the\s+log\s+level\s+WARNING\s+is\s+not\s+allowed/', $section),
			'The S1.13 record does not record the Hop 5 fatal message'
		);
		$this->assertSame(
			1,
			preg_match('/7\.1\.4\s+`Logger::assertLevel`\s+via\s+the\s+DI\s+factory\'s\s+`setLevel`/', $section),
			'The S1.13 record does not record the Hop 5 fatal source entry point'
		);

		// Hop 5: the full source chain from the local .env to the throw.
		$this->assertSame(
			1,
			preg_match('/Source\s+chain:\s+local\s+`\.env`\s+`ELGG_DEBUG_LEVEL=WARNING`\s+\(2\.3-era\s+uppercase\)\s+→\s+`settings\.php`\s+whitelist\s+→\s+7\.1\.4\s+DI\s+`internal_services\.php:92`\s+→\s+throw\s+on\s+every\s+boot/', $section),
			'The S1.13 record does not record the Hop 5 source chain from the local .env to the boot throw'
		);

		// Hop 5 resolution: the whitelist moved to the PSR-3 set.
		$this->assertSame(
			1,
			preg_match('/the\s+`settings\.php`\s+whitelist\s+and\s+docblock\s+moved\s+to\s+the\s+PSR-3\s+set/', $section),
			'The S1.13 record does not record the Hop 5 whitelist resolution to the PSR-3 set'
		);
		$this->assertSame(
			1,
			preg_match('/`\.env\.example`\s+default\s+`WARNING`\s+→\s+`warning`/', $section),
			'The S1.13 record does not record the Hop 5 .env.example default resolution'
		);
		$this->assertSame(
			1,
			preg_match('/local\s+`\.env`\s+sed\s+to\s+`warning`/', $section),
			'The S1.13 record does not record the Hop 5 local .env resolution'
		);
		$this->assertSame(
			1,
			preg_match('/The\s+core\'s\s+`MigrateDebugConfig`\s+skip\s+was\s+expected\s+\(value\s+already\s+PSR-3\)/', $section),
			'The S1.13 record does not record the expected MigrateDebugConfig skip'
		);
	}
}
