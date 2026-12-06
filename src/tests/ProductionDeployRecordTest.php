<?php

class ProductionDeployRecordTest extends \PHPUnit\Framework\TestCase
{
	/**
	 * Story S1.13 Step 7 guard: the runbook's Step 7 record must keep pinning
	 * the production deployment surface: the two email fix commits, the gated
	 * production fast-forward, the rebuild at the 7.1.4/8.5.13 pin, the record
	 * commit, and the matching Run log row. The live deploy, migration, and
	 * site walk stay manual verification scope; these assertions pin the
	 * recorded evidence only.
	 *
	 * Record note (audit finding, approved as-is): the Run log carries no row
	 * pairing the Step 6 backup with a production migration; its 2026-12-02
	 * row classifies the deploy as an application-only redeploy with no data
	 * operation, while the durable fe06e6fe1 body concludes "production
	 * deployed, migrated (31=31 tables)". The tests pin the record as it
	 * stands; a record reconciliation would come with a test revision.
	 *
	 * Phrase tokens match across wrapped lines: the runbook wraps its
	 * markdown at a fixed width, so section text is whitespace-normalized
	 * before matching (the first run failed on a phrase split across lines).
	 *
	 * Test 2 scope: the completion bullet's production claim only; the
	 * five-hop chain string is pinned by SequentialMigrationRecordTest and
	 * is deliberately not re-asserted here.
	 *
	 * Test 3 scope: the post-rebuild probe figures and the lost-password
	 * email delivery chain; the ini directive surface behind the probe
	 * result is guarded by AppPhpExtensionsTest and not re-asserted here.
	 */

	private function repoDir()
	{
		// src/tests/<this file> -> repository root
		return dirname(__DIR__, 2);
	}

	private function runbookContents()
	{
		$path = $this->repoDir() . '/docs/deployment/deploy_runbook.md';
		$this->assertFileExists($path, 'docs/deployment/deploy_runbook.md missing');
		$contents = file_get_contents($path);
		$this->assertNotFalse($contents, 'docs/deployment/deploy_runbook.md is not readable');
		return $contents;
	}

	/**
	 * Text with whitespace collapsed to single spaces: the runbook wraps its
	 * markdown lines at a fixed width, so a phrase may span a line break.
	 */
	private function normalized($text)
	{
		return trim((string) preg_replace('/\s+/', ' ', $text));
	}

	/** The S1.13 record section, normalized for token matching. */
	private function recordSection()
	{
		$contents = $this->runbookContents();
		$start = strpos($contents, '## Elgg major-version upgrade sequence (S1.13 record)');
		$this->assertNotFalse($start, 'S1.13 record section missing from the runbook');
		$end = strpos($contents, '## Run log', $start);
		$this->assertNotFalse($end, 'Run log heading missing from the runbook');
		return $this->normalized(substr($contents, $start, $end - $start));
	}

	/** The Run log section, normalized for token matching. */
	private function runLogSection()
	{
		$contents = $this->runbookContents();
		$start = strpos($contents, '## Run log');
		$this->assertNotFalse($start, 'Run log heading missing from the runbook');
		return $this->normalized(substr($contents, $start));
	}

	public function testStep7DeployRecordPinsProductionDeployment()
	{
		$record = $this->recordSection();

		// The Step 7 bullet must keep the deploy identifiers: the email fix
		// commits, the redeploy and record commits, the gated fast-forward
		// range, and the rebuild pin.
		foreach ([
			'Step 7 production deploy and email verification',
			'dbd17e88c',
			'6fc5c9ea5',
			'a06cac259',
			'fe06e6fe1',
			'3bb9f63d6..a06cac259',
			'git push origin main:production',
			'Coolify rebuild at the 7.1.4/8.5.13 pin',
		] as $token) {
			$this->assertNotFalse(
				strpos($record, $token),
				"S1.13 record must pin the Step 7 deploy token: $token"
			);
		}

		// The Run log row for the deploy date must carry the redeploy commit
		// and its recorded classification (pinned as it stands; see the
		// docblock record note).
		$runLog = $this->runLogSection();
		foreach ([
			'| 2026-12-02 |',
			'`a06cac259`',
			'application-only redeploy (email fixes), no data operation',
			'S1.13 Step 7 redeploy',
		] as $token) {
			$this->assertNotFalse(
				strpos($runLog, $token),
				"Run log must keep the 2026-12-02 Step 7 row token: $token"
			);
		}
	}

	public function testCompletionBulletPinsProductionUpgradeClaim()
	{
		$record = $this->recordSection();

		// The completion bullet must keep the production claim and the
		// requirement marker. The five-hop chain string itself is already
		// pinned by SequentialMigrationRecordTest (the section intro
		// paragraph); this test scopes to the gap and does not re-assert it.
		foreach ([
			'Sequential upgrade path complete (REQ-FR-PU-5)',
			'executed locally and in production on PHP 8.5.13',
			'reusable template for future major-version moves',
		] as $token) {
			$this->assertNotFalse(
				strpos($record, $token),
				"S1.13 record must pin the production completion token: $token"
			);
		}
	}

	public function testPostRebuildVerificationPinsProbeAndEmailRecord()
	{
		$record = $this->recordSection();

		// The Step 7 bullet must keep the four post-rebuild probe figures:
		// 0 already-loaded startup warnings, the msmtp override baked with
		// 1 match, 0 extension= lines in the overwriting ini, and the four
		// extensions loaded via the base image's loaders.
		foreach ([
			'Post-rebuild probes: 0 already-loaded startup warnings (ini dedup)',
			"the msmtp override baked (1 match in the container's `settings.php`)",
			'0 `extension=` lines in the overwriting conf.d ini',
			"pdo_mysql/gd/zip/intl all loaded via the base image's docker-php-ext loaders",
		] as $token) {
			$this->assertNotFalse(
				strpos($record, $token),
				"S1.13 record must pin the post-rebuild probe token: $token"
			);
		}

		// The Step 7 bullet must keep the lost-password email delivery
		// record: the transport chain and the envelope sender.
		foreach ([
			'Lost-password email delivered end-to-end (user-confirmed)',
			'Symfony sendmail transport',
			'`/usr/local/bin/msmtp-sendmail -t`',
			'stackmail relay, envelope from `noreply@spiritualfamily.online`',
		] as $token) {
			$this->assertNotFalse(
				strpos($record, $token),
				"S1.13 record must pin the email delivery token: $token"
			);
		}
	}
}
