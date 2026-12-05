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

		// The full five-hop version chain (figures only; the record's
		// prose wording is not asserted)
		$this->assertSame(
			1,
			preg_match('/2\.3\.17\s+→\s+3\.3\.25\s+→\s+4\.3\.10\s+→\s+5\.1\.12\s+→\s+6\.3\.10\s+→\s+7\.1\.4/', $section),
			'The S1.13 record does not carry the five-hop version chain'
		);

		// Hop swap pins and run commits (identifiers only)
		foreach (array(
			'b84b6e1', '1eca8db2', '87b34fe9',
			'816202ec3', '6c4cf3b0e', '64681d0bc',
		) as $token) {
			$this->assertStringContainsString($token, $section);
		}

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

		// Wrap-tolerant figure patterns (figures only; the record's
		// prose wording is not asserted)
		$figures = array(
			'44\/44', '88541\s+→\s+88554', '38\s+→\s+32',
			'88554\s+→\s+88559', '52\s+→\s+54', '87105\s+→\s+87106',
			'31\s+→\s+31', '54\s+→\s+57', '57\s+→\s+58',
			'87111\s+→\s+87112', '51016', '1156', '287',
		);
		foreach ($figures as $figure) {
			$this->assertSame(
				1,
				preg_match('/' . $figure . '/', $section),
				"The S1.13 record does not record the figure $figure"
			);
		}
	}

	/**
	 * Must Support: "Complete every required data and schema migration
	 * step without unresolved errors"
	 *
	 * Gap-scoped: the per-hop completion figures are Test 2's coverage
	 * and the chain record is Test 1's; neither is re-asserted here.
	 * This test pins the recorded blockers' identifiers and the Hop 5
	 * fatal's verbatim log quote (identifiers only; the narrative prose
	 * is not asserted).
	 */
	public function testRecordDocumentsBlockersWithResolutions()
	{
		$section = $this->recordSection();

		// Blocker identifiers and fix artifacts (identifiers only)
		$tokens = array(
			'upgrade.php', 'ElggUpgrade', '1366', 'varchar(252)',
			'innodb_large_prefix', '1193', '8a5e563', 'utf8mb4_general_ci',
			'ELGG.ERROR', 'embed', 'S1.11', 'Logger::assertLevel',
			'ELGG_DEBUG_LEVEL=WARNING', 'internal_services.php:92',
			'MigrateDebugConfig', '.env.example',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $section);
		}

		// The Hop 5 fatal's verbatim log quote (evidence, not narrative)
		$this->assertSame(
			1,
			preg_match('/Using\s+the\s+log\s+level\s+WARNING\s+is\s+not\s+allowed/', $section),
			'The S1.13 record does not quote the Hop 5 fatal message'
		);
	}
}
