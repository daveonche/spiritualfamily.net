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
 * UpgradeExecutionRecordTest reads the runbook, and its consolidated
 * test pins the record's tokens and figures — neither asserts the
 * blocker, the remediation commits, or the platform-checks statement;
 * this suite covers that gap.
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
	 * Machine checkable tokens and figures only: the blocker and
	 * remediation identifiers, the schema-delta and entity-count
	 * figures, and the gotcha identifiers for the next hop. Prose
	 * wording in the narrative record is not asserted.
	 */
	public function testRecordPinsMachineCheckableTokens()
	{
		$section = $this->recordSection();

		$tokens = array(
			'ext-intl', '41ffabc', 'extension=intl',
			'docker/app/php/extensions.ini', '32114a6', 'libicu-dev',
			'docker-php-ext-install', '--ignore-platform-reqs',
			'S1.13', 'force=1', 'code-live-before-schema',
			'PHP_VERSION=8.2', '1146', '287',
		);
		foreach ($tokens as $token) {
			$this->assertStringContainsString($token, $section);
		}

		// Schema-delta and entity-count figures (figures only)
		foreach (array('31\s+→\s+31', '86923\s+→\s+86928') as $figure) {
			$this->assertSame(
				1,
				preg_match('/' . $figure . '/', $section),
				"The S1.12 record does not record the figure $figure"
			);
		}
	}


}
