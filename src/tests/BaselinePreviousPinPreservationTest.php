<?php

/**
 * Step 2 tests for Story S1.12 — the previous pin preserved as the
 * resolution record.
 *
 * Verifies that docs/baseline/baseline.md's "Upgrade-Stage Pin (Story
 * S1.11 Step 1)" section preserves the third-hop pair (5.1.12, 8.2.21)
 * as the resolution record while the Pinned Versions table carries the
 * new pair as the active pin (Must Support: "Baseline documentation
 * updated so the new pair is the active pin, with the previous pin
 * preserved as the resolution record").
 *
 * Coverage-audit evidence: a repo-wide search over src/tests/ for the
 * previous-pin keywords (5.1.12, S1.11, Upgrade-Stage Pin) matched only
 * BaselineUpgradeResolutionTest, whose section regex reads the S1.12
 * record exclusively — no suite asserts the S1.11 section or the 5.1.12
 * value; this suite covers that gap.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class BaselinePreviousPinPreservationTest extends \PHPUnit\Framework\TestCase
{
	/** The previous-hop core version preserved as the resolution record (docs/baseline/baseline.md). */
	const PREVIOUS_CORE_VERSION = '5.1.12';

	/** The previous-hop runtime version preserved as the resolution record (docs/baseline/baseline.md). */
	const PREVIOUS_RUNTIME_VERSION = '8.2.21';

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
	 * The "## Upgrade-Stage Pin (Story S1.11 Step 1)" section of the
	 * baseline doc — the preserved previous-pin record, from its heading
	 * to the next top-level heading. Scoping keeps every assertion
	 * reading only the S1.11 record: the S1.12 record above it and the
	 * Pinned Versions table must never double-match.
	 */
	private function preservedSection()
	{
		$file = $this->docsBaselineFile();
		$this->assertFileExists($file);
		$doc = file_get_contents($file);

		$this->assertSame(
			1,
			preg_match('/^## Upgrade-Stage Pin \(Story S1\.11 Step 1\)$(.*?)(?=^## |\z)/ms', $doc, $match),
			'Expected exactly one "## Upgrade-Stage Pin (Story S1.11 Step 1)" section in the baseline doc'
		);

		return $match[1];
	}

	/**
	 * Must Support: "with the previous pin preserved as the resolution
	 * record"
	 */
	public function testPreviousPinPreservedAsResolutionRecord()
	{
		$section = $this->preservedSection();

		// Exactly one upgrade-target row in the preserved record's table.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*Elgg core \(upgrade target\)\s*\|\s*([^|]+?)\s*\|/m', $section, $matches),
			'Expected exactly one "Elgg core (upgrade target)" row in the S1.11 Step 1 resolution record'
		);

		// The previous core pin is recorded at its exact version.
		$this->assertSame(
			self::PREVIOUS_CORE_VERSION,
			trim($matches[1][0]),
			'The preserved resolution record does not record the previous core pin at its exact version'
		);

		// No floating constraint characters — an exact pin.
		$this->assertDoesNotMatchRegularExpression(
			'/[<>*~^|,]/',
			trim($matches[1][0]),
			'The preserved upgrade target must be an exact pin with no open-ended range'
		);

		// Exactly one runtime row in the preserved record's table.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*PHP runtime\s*\|\s*([^|]+?)\s*\|/m', $section, $runtimeMatches),
			'Expected exactly one "PHP runtime" row in the S1.11 Step 1 resolution record'
		);

		// The previous runtime pin is recorded at its exact version.
		$this->assertSame(
			self::PREVIOUS_RUNTIME_VERSION,
			trim($runtimeMatches[1][0]),
			'The preserved resolution record does not record the previous runtime pin at its exact version'
		);
	}

	/**
	 * The active core pin from the baseline doc's "## Pinned Versions"
	 * table — the canonical pin record, scoped from its heading to the
	 * next top-level heading. The value itself is guarded by
	 * BaselineVersionTest::testSinglePinnedCoreVersionInDocumentation;
	 * this reader only feeds the distinctness relationship.
	 */
	private function activeCorePin()
	{
		$file = $this->docsBaselineFile();
		$this->assertFileExists($file);
		$doc = file_get_contents($file);

		$this->assertSame(
			1,
			preg_match('/^## Pinned Versions$(.*?)(?=^## |\z)/ms', $doc, $section),
			'Expected exactly one "## Pinned Versions" section in the baseline doc'
		);

		$this->assertSame(
			1,
			preg_match_all('/^\|\s*Elgg core\s*\|\s*([^|]+?)\s*\|/m', $section[1], $matches),
			'Expected exactly one "Elgg core" row in the Pinned Versions table'
		);

		return trim($matches[1][0]);
	}

	/**
	 * Must Support: "Baseline documentation updated so the new pair is
	 * the active pin, with the previous pin preserved as the resolution
	 * record"
	 *
	 * Core row only: the runtime pin did not move at this hop (8.2.21 on
	 * both sides), so runtime distinctness does not hold and is not
	 * asserted.
	 */
	public function testPreservedRecordIsDistinctFromActivePin()
	{
		$preserved = $this->preservedSection();

		// Exactly one upgrade-target row in the preserved record's table.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*Elgg core \(upgrade target\)\s*\|\s*([^|]+?)\s*\|/m', $preserved, $preservedMatches),
			'Expected exactly one "Elgg core (upgrade target)" row in the S1.11 Step 1 resolution record'
		);
		$preservedTarget = trim($preservedMatches[1][0]);

		// The active pin from the canonical Pinned Versions table.
		$activePin = $this->activeCorePin();

		// The preserved record is a record, not the active pin: the two
		// values must differ.
		$this->assertNotSame(
			$preservedTarget,
			$activePin,
			'The preserved resolution record must not be confused with the active pin'
		);
	}
}
