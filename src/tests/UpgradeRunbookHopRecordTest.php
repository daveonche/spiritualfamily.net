<?php

/**
 * Step 9 tests for Story S1.12 — the runbook hop record: blockers and
 * their remediations, and the gotchas record for the next hop.
 *
 * Verifies that docs/deployment/deploy_runbook.md's "Elgg major-version
 * upgrade sequence (S1.12 record)" section records the hop's defining
 * blocker (the ext-intl platform requirement) with its failure evidence
 * and both remediations — the app-image ini fix (commit 41ffabc) and the
 * CI twin remediation (commit 32114a6) — with platform checks staying
 * enforced (Must Support: "The runbook extended with this hop's
 * procedure, blockers and their remediations, and the verification
 * figures").
 *
 * Coverage-audit evidence: a repo-wide search over src/tests/ for the
 * runbook/S1.12/gotcha keywords (git --no-pager grep -l -i -E
 * "runbook|S1\.12|gotcha" -- src/tests/) enumerated four suites; only
 * UpgradeExecutionRecordTest reads the runbook, and its two tests assert
 * the official-routine record and the remediation-outcome/migrations
 * figures — neither asserts the blocker, the remediation commits, or the
 * platform-checks statement; this suite covers that gap.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class UpgradeRunbookHopRecordTest extends \PHPUnit\Framework\TestCase
{
	private function recordFile()
	{
		return dirname(dirname(__DIR__)) . '/docs/deployment/deploy_runbook.md';
	}

	/**
	 * The "## Elgg major-version upgrade sequence (S1.12 record)" section
	 * of the runbook — the Step 9 record, from its heading to the next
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
	 * Must Support: "The runbook extended with this hop's procedure,
	 * blockers and their remediations, and the verification figures"
	 *
	 * Gap-scoped: the blocker and its remediations only. The official-
	 * routine record and the remediation-outcome/migrations figures are
	 * UpgradeExecutionRecordTest's coverage and are never re-asserted
	 * here.
	 */
	public function testRecordDocumentsBlockerAndRemediations()
	{
		$section = $this->recordSection();

		// The blocker is recorded and identified as the hop's defining issue.
		$this->assertSame(
			1,
			preg_match('/ext-intl\s+platform\s+requirement\s+\(the\s+hop\'s\s+defining\s+issue\)/', $section),
			'The S1.12 record does not identify the ext-intl platform requirement as the hop\'s defining issue'
		);

		// The failure evidence is quoted: the composer resolution-phase abort.
		$this->assertSame(
			1,
			preg_match('/Problem\s+1:\s+elgg\/elgg\s+6\.3\.10\s+requires\s+ext-intl\s+\*\s+->\s+it\s+is\s+missing\s+from\s+your\s+system/', $section),
			'The S1.12 record does not quote the composer resolution-phase abort'
		);

		// The app-image remediation is recorded with its commit.
		$this->assertSame(
			1,
			preg_match('/Remediation\s+\(commit\s+`41ffabc`\):\s+`extension=intl`\s+added\s+to\s+`docker\/app\/php\/extensions\.ini`/', $section),
			'The S1.12 record does not record the extension=intl remediation with its commit'
		);

		// The CI twin remediation is recorded with its commit.
		$this->assertSame(
			1,
			preg_match('/CI\s+twin\s+remediation\s+\(commit\s+`32114a6`\)/', $section),
			'The S1.12 record does not record the CI twin remediation with its commit'
		);
		$this->assertSame(
			1,
			preg_match('/installs\s+`libicu-dev`/', $section),
			'The S1.12 record does not record the libicu-dev install in the CI remediation'
		);
		$this->assertSame(
			1,
			preg_match('/compiles\s+`gd intl`\s+via\s+`docker-php-ext-install`/', $section),
			'The S1.12 record does not record the gd intl compilation via docker-php-ext-install'
		);

		// Platform checks stay enforced — no ignore-platform-reqs escape hatch.
		$this->assertSame(
			1,
			preg_match('/platform\s+checks\s+stay\s+enforced\s+\(no\s+`--ignore-platform-reqs`\s+anywhere\)/', $section),
			'The S1.12 record does not state that platform checks stay enforced'
		);
	}

	/**
	 * Must Support: "The runbook extended with this hop's procedure,
	 * blockers and their remediations, and the verification figures"
	 *
	 * Gap-scoped: the schema-delta-none record and the entity-count
	 * preservation figures only. The elggjr_migrations 54 → 57 delta, the
	 * shipped-migration-files figure, and the "three applied, none skipped
	 * or failed" outcome are UpgradeExecutionRecordTest's coverage and are
	 * never re-asserted here.
	 */
	public function testRecordDocumentsSchemaDeltaAndEntityCounts()
	{
		$section = $this->recordSection();

		// The schema-delta record heading: none, per the recorded expectation.
		$this->assertSame(
			1,
			preg_match('/Schema\s+delta,\s+5\s+→\s+6\s+—\s+none\s+\(recorded\s+expectation\s+confirmed\)/', $section),
			'The S1.12 record does not carry the schema-delta-none heading'
		);

		// The table count: 31 → 31 with a zero-line pre/post diff.
		$this->assertSame(
			1,
			preg_match('/31\s+→\s+31\s+tables\s+\(pre\/post\s+diff\s+0\s+lines\)/', $section),
			'The S1.12 record does not record the 31 → 31 table count with a zero-line diff'
		);

		// Entity-count preservation: object growth from the run, zero loss.
		$this->assertSame(
			1,
			preg_match('/object\s+86923\s+→\s+86928\s+\(\+5,\s+growth\s+from\s+the\s+run\)/', $section),
			'The S1.12 record does not record the object entity growth figure'
		);

		// The unchanged entity types with their exact counts.
		$this->assertSame(
			1,
			preg_match('/user\s+1146\s+\/\s+group\s+287\s+\/\s+site\s+1\s+unchanged\s+\(zero\s+loss\)/', $section),
			'The S1.12 record does not record the unchanged entity-type counts'
		);

		// The forward expectation recorded for S1.13.
		$this->assertSame(
			1,
			preg_match('/Recorded\s+expectation\s+for\s+S1\.13:\s+no\s+schema\s+delta\s+at\s+the\s+5\s+→\s+6\s+boundary/', $section),
			'The S1.12 record does not record the no-schema-delta expectation for S1.13'
		);
	}

	/**
	 * Must Support: "Newly discovered operational gotchas recorded for
	 * the next hop"
	 *
	 * Gap-scoped: the gotchas paragraph only. The no-schema-delta
	 * expectation for S1.13 is Test 2's coverage and is not re-asserted
	 * here.
	 */
	public function testRecordCarriesGotchasForNextHop()
	{
		$section = $this->recordSection();

		// The gotchas paragraph heading.
		$this->assertSame(
			1,
			preg_match('/For\s+the\s+next\s+upgrade\s+point\s+\(S1\.13\)\./', $section),
			'The S1.12 record does not carry the gotchas paragraph for the next upgrade point'
		);

		// The code-live-before-schema window expectation, with its
		// classification and verification guidance.
		$this->assertSame(
			1,
			preg_match('/Expect\s+the\s+code-live-before-schema\s+window\s+at\s+every\s+upgrade-point\s+deploy\s+—\s+classify\s+by\s+URL\s+class\s+\+\s+window\s+bounds,\s+verify\s+the\s+affected\s+page\s+class\s+after\s+the\s+run/', $section),
			'The S1.12 record does not record the code-live-before-schema window expectation for S1.13'
		);

		// The force=1 cron gotcha: empty 200 by design, the bypass, and
		// the verification path.
		$this->assertSame(
			1,
			preg_match('/A\s+manual\s+trigger\s+of\s+a\s+non-due\s+cron\s+interval\s+returns\s+an\s+empty\s+200\s+by\s+design\s+—\s+append\s+`&force=1`\s+to\s+the\s+signed\s+URL/', $section),
			'The S1.12 record does not record the force=1 cron gotcha and its bypass'
		);
		$this->assertSame(
			1,
			preg_match('/verify\s+via\s+the\s+scheduled-task\s+log\'s\s+completion\s+lines,\s+not\s+the\s+HTTP\s+status/', $section),
			'The S1.12 record does not record the scheduled-task-log verification path for cron triggers'
		);

		// The fresh-restore ownership for S1.13.
		$this->assertSame(
			1,
			preg_match('/S1\.13\s+owns\s+the\s+fresh\s+database\s+\+\s+dataroot\s+restore\s+from\s+the\s+old\s+host/', $section),
			'The S1.12 record does not record that S1.13 owns the fresh database + dataroot restore'
		);

		// The stale-runtime warning: check PHP_VERSION overrides before
		// any rebuild — S1.13 moves to PHP 8.3.
		$this->assertSame(
			1,
			preg_match('/Check\s+for\s+stale\s+`PHP_VERSION`\s+overrides\s+before\s+any\s+rebuild\s+—\s+S1\.13\s+moves\s+the\s+runtime\s+to\s+PHP\s+8\.3/', $section),
			'The S1.12 record does not record the stale PHP_VERSION warning for the PHP 8.3 move'
		);
		$this->assertSame(
			1,
			preg_match('/a\s+stale\s+`PHP_VERSION=8\.2`\s+export\s+would\s+rebuild\s+the\s+wrong\s+image/', $section),
			'The S1.12 record does not record the consequence of a stale PHP_VERSION export'
		);
	}
}
