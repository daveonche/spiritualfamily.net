<?php

/**
 * Step 1 tests for Story S1.12 — the resolution record for the fourth
 * sequential upgrade hop (Elgg 5 → Elgg 6).
 *
 * Verifies that docs/baseline/baseline.md's "Upgrade-Stage Pin (Story
 * S1.12 Step 1)" section records the exact upgrade target resolved from
 * the official release information (Packagist version metadata queried
 * via `composer show -a elgg/elgg`), with the query date and the
 * newest-stable rationale — the static proxy for the live query (Manual
 * Verification: "The recorded target pair is exact (no floating
 * constraints) and cites the official source and query date").
 *
 * Coverage-audit evidence: a repo-wide search over src/tests/ for the
 * resolution-record keywords (6.3.10, Upgrade-Stage Pin, newest stable,
 * Packagist, S1.12) matched only the three pair-guard suites
 * (BaselineVersionTest, BaselineRuntimeVersionTest,
 * BaselineDependencyPinTest); none of them reads the Upgrade-Stage Pin
 * section — this suite covers that gap.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class BaselineUpgradeResolutionTest extends \PHPUnit\Framework\TestCase
{
	/** The exact upgrade target resolved for this hop (docs/baseline/baseline.md). */
	const PINNED_UPGRADE_TARGET = '6.3.10';

	/** The recorded resolution query date (docs/baseline/baseline.md). */
	const RESOLUTION_QUERY_DATE = '2026-11-18';

	/** The runtime version the resolution record pins (docs/baseline/baseline.md). */
	const PINNED_RUNTIME_VERSION = '8.2.21';

	private function srcDir()
	{
		return dirname(__DIR__);
	}

	/** Repository-root docs/baseline/baseline.md, resolved from this file's location. */
	private function docsBaselineFile()
	{
		return dirname($this->srcDir()) . '/docs/baseline/baseline.md';
	}

	/**
	 * The "## Upgrade-Stage Pin (Story S1.12 Step 1)" section of the
	 * baseline doc — the canonical resolution record, from its heading to
	 * the next top-level heading. Scoping keeps every assertion reading
	 * only the S1.12 record: the later S1.9–S1.11 upgrade-stage sections
	 * carry their own tables, and the Pinned Versions table must never
	 * double-match.
	 */
	private function resolutionSection()
	{
		$file = $this->docsBaselineFile();
		$this->assertFileExists($file);
		$doc = file_get_contents($file);

		$this->assertSame(
			1,
			preg_match('/^## Upgrade-Stage Pin \(Story S1\.12 Step 1\)$(.*?)(?=^## |\z)/ms', $doc, $match),
			'Expected exactly one "## Upgrade-Stage Pin (Story S1.12 Step 1)" section in the baseline doc'
		);

		return $match[1];
	}

	/**
	 * Must Support: "Resolution of the newest stable release of the next
	 * major core version from official release information"
	 *
	 * Manual Verification: "The recorded target pair is exact (no
	 * floating constraints) and cites the official source and query date"
	 */
	public function testResolutionRecordCarriesExactOfficialTargetAndSourceDate()
	{
		$section = $this->resolutionSection();

		// Exactly one upgrade-target row in the resolution record's table.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*Elgg core \(upgrade target\)\s*\|\s*([^|]+?)\s*\|/m', $section, $matches),
			'Expected exactly one "Elgg core (upgrade target)" row in the S1.12 Step 1 resolution record'
		);

		// The target is recorded at the exact resolved version.
		$this->assertSame(
			self::PINNED_UPGRADE_TARGET,
			trim($matches[1][0]),
			'The recorded upgrade target does not match the exact resolved version'
		);

		// No floating constraint characters — an exact pin.
		$this->assertDoesNotMatchRegularExpression(
			'/[<>*~^|,]/',
			trim($matches[1][0]),
			'The recorded upgrade target must be an exact pin with no open-ended range'
		);

		// The official source: the resolution query command, cited verbatim.
		$this->assertSame(
			1,
			preg_match('/`composer show -a elgg\/elgg`/', $section),
			'The resolution record does not cite the official source query command'
		);

		// The query date, so the resolution is auditable later.
		$this->assertSame(
			1,
			preg_match('/' . self::RESOLUTION_QUERY_DATE . '/', $section),
			'The resolution record does not record the query date ' . self::RESOLUTION_QUERY_DATE
		);

		// The newest-stable rationale: the 6.x line ends at the target.
		$this->assertSame(
			1,
			preg_match('/Newest stable 6\.x release/', $section),
			'The resolution record does not carry the newest-stable rationale'
		);
		$this->assertSame(
			1,
			preg_match('/`6\.3\.x-dev` above it is a branch, not a release/', $section),
			'The resolution record does not document why the next-higher version string was not selected'
		);
	}

	/**
	 * Must Support: "Determination of the exact runtime version that
	 * release requires"
	 *
	 * Gap-scoped: the codebase-level determination (vendored manifest
	 * constraint + satisfaction logic) is covered by
	 * BaselineRuntimeVersionTest::testPlatformPhpPinSatisfiesCoreConstraint;
	 * this test asserts only the resolution record's own runtime row.
	 */
	public function testResolutionRecordRecordsRuntimeRequirementDetermination()
	{
		$section = $this->resolutionSection();

		// Exactly one runtime row in the resolution record's table: the
		// version cell and the source cell captured separately.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*PHP runtime\s*\|\s*([^|]+?)\s*\|\s*([^|]+?)\s*\|/m', $section, $matches),
			'Expected exactly one "PHP runtime" row in the S1.12 Step 1 resolution record'
		);

		// The pinned value plus the explicit pin-does-not-move marker.
		$this->assertSame(
			self::PINNED_RUNTIME_VERSION . ' (unchanged)',
			trim($matches[1][0]),
			'The runtime row must record the pinned value with the explicit "(unchanged)" marker'
		);

		// The exact requirement the release declares is recorded in the
		// row's source cell.
		$this->assertStringContainsString(
			'"php": ">=8.2"',
			$matches[2][0],
			'The runtime row does not record the exact requirement the release declares'
		);

		// The version-specific metadata query is cited — distinct from
		// the bare resolution command Test 1 asserts.
		$this->assertSame(
			1,
			preg_match('/`composer show -a elgg\/elgg ' . self::PINNED_UPGRADE_TARGET . '`/', $section),
			'The runtime row does not cite the version-specific metadata query'
		);
	}

	/**
	 * Must Support: "A recorded decision on whether the currently pinned
	 * runtime satisfies the new requirement"
	 *
	 * Gap-scoped: the codebase-level satisfaction logic over the vendored
	 * manifest is covered by
	 * BaselineRuntimeVersionTest::testPlatformPhpPinSatisfiesCoreConstraint;
	 * this test asserts only the resolution record's own decision — and
	 * re-derives its verdict from the record's own cells, so a record
	 * claiming satisfaction for an unsatisfiable pair fails.
	 */
	public function testResolutionRecordCarriesSatisfactionDecision()
	{
		$section = $this->resolutionSection();

		// The runtime row's version and source cells, captured separately.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*PHP runtime\s*\|\s*([^|]+?)\s*\|\s*([^|]+?)\s*\|/m', $section, $matches),
			'Expected exactly one "PHP runtime" row in the S1.12 Step 1 resolution record'
		);
		$versionCell = trim($matches[1][0]);
		$sourceCell = trim($matches[2][0]);

		// The recorded decision: satisfaction plus consequence, wrap-tolerant.
		$this->assertSame(
			1,
			preg_match(
				'/the\s+pinned\s+' . preg_quote(self::PINNED_RUNTIME_VERSION, '/') . '\s+runtime\s+satisfies\s+it,\s+so\s+the\s+runtime\s+pin\s+does\s+not\s+move/',
				$sourceCell
			),
			'The runtime row does not record the satisfaction decision and its consequence'
		);

		// The recorded decision must itself hold: re-derive the verdict from
		// the record's own cells — the pinned version from the version cell,
		// the declared requirement from the source cell.
		$this->assertSame(
			1,
			preg_match('/^(\d+\.\d+\.\d+)/', $versionCell, $pinned),
			'The runtime row version cell does not start with an exact pinned version'
		);
		$this->assertSame(
			1,
			preg_match('/"php":\s*"(>=\d+\.\d+)"/', $sourceCell, $required),
			'The runtime row source cell does not record the declared requirement'
		);
		$this->assertTrue(
			version_compare($pinned[1], $required[1], '>='),
			'The resolution record claims satisfaction, but the recorded pair does not satisfy it: '
			. $pinned[1] . ' vs ' . $required[1]
		);

		// The record answers the decision question explicitly.
		$this->assertStringContainsString(
			'satisfies',
			$sourceCell,
			'The runtime row does not state the satisfaction verdict explicitly'
		);
	}
}
