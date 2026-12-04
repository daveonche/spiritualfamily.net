<?php

/**
 * Step 1 tests for Story S1.13 — the resolution record for the final
 * sequential upgrade hop (Elgg 6 → Elgg 7).
 *
 * Verifies that docs/baseline/baseline.md's "Upgrade-Stage Pin (Story
 * S1.13 Step 1)" section records the exact upgrade target pair resolved
 * from the official release information (docs/tech_stack.md,
 * Packagist-grounded during story analysis) and the upstream base image's
 * tag listing (user-directed newest-exact-tag runtime target), with the
 * resolution dates and the floating-tag exclusion — the static proxy for
 * the live inspection (Manual Verification: "Inspect the active version
 * configuration and project documentation").
 *
 * Coverage-audit evidence: repo-wide searches over src/tests/ for the
 * S1.13 pin values (7\.1\.4, 8\.5\.13) and the resolution-record keywords
 * (Upgrade-Stage Pin, S1\.13, tech_stack, resolution record, Superseded)
 * returned nine and seven files respectively; every hit was read. The
 * two section-reading suites are regex-scoped elsewhere
 * (BaselinePreviousPinPreservationTest reads the S1.11 section,
 * BaselineUpgradeResolutionTest the S1.12 section); the remaining hits
 * guard non-baseline artifacts (manifest/lock, Dockerfile/compose,
 * .env.example, logging wiring, plugin dispositions, runbook records).
 * No suite reads the S1.13 section — this suite covers that gap.
 *
 * PHPUnit 4.8: class name must match the file name and extend the
 * un-namespaced \PHPUnit\Framework\TestCase.
 */
class BaselineUpgradeTargetPinTest extends \PHPUnit\Framework\TestCase
{
	/** The exact upgrade target resolved for this hop (docs/baseline/baseline.md). */
	const PINNED_UPGRADE_TARGET = '7.1.4';

	/** The runtime version the resolution record pins (docs/baseline/baseline.md). */
	const PINNED_RUNTIME_VERSION = '8.5.13';

	/** The recorded core-resolution date (docs/baseline/baseline.md). */
	const CORE_RESOLUTION_DATE = '2026-11-29';

	/** The recorded runtime-resolution date (docs/baseline/baseline.md). */
	const RUNTIME_RESOLUTION_DATE = '2026-11-30';

	/** The runtime base-image digest the record cites (docs/baseline/baseline.md). */
	const RUNTIME_BASE_DIGEST = 'sha256:81219c4055a577f76058fc3ac33c5e7592c7e06973db8d5845a310de7e311008';

	private function srcDir()
	{
		return dirname(__DIR__);
	}

	/** Repository-root docs/baseline/baseline.md, resolved from this file's location. */
	private function docsBaselineFile()
	{
		return dirname($this->srcDir()) . '/docs/baseline/baseline.md';
	}

	/** Repository-root docs/tech_stack.md, resolved from this file's location. */
	private function techStackDoc()
	{
		return file_get_contents(dirname($this->srcDir()) . '/docs/tech_stack.md');
	}

	/**
	 * Returns the body of the "## <title>" section of a document, up to
	 * the next same-level heading or end of file; '' when absent.
	 */
	private function docSection($doc, $title)
	{
		$start = strpos($doc, '## ' . $title);
		if ($start === false) {
			return '';
		}
		$next = strpos($doc, "\n## ", $start + 1);
		if ($next === false) {
			return substr($doc, $start);
		}
		return substr($doc, $start, $next - $start);
	}

	/**
	 * The "## Upgrade-Stage Pin (Story S1.13 Step 1)" section of the
	 * baseline doc — the final hop's resolution record, from its heading
	 * to the next top-level heading. Scoping keeps every assertion
	 * reading only the S1.13 record: the Pinned Versions table above it
	 * and the S1.12 record below it must never double-match.
	 */
	private function s1_13Section()
	{
		$file = $this->docsBaselineFile();
		$this->assertFileExists($file);
		$doc = file_get_contents($file);

		$this->assertSame(
			1,
			preg_match('/^## Upgrade-Stage Pin \(Story S1\.13 Step 1\)$(.*?)(?=^## |\z)/ms', $doc, $match),
			'Expected exactly one "## Upgrade-Stage Pin (Story S1.13 Step 1)" section in the baseline doc'
		);

		return $match[1];
	}

	/**
	 * The "## Upgrade-Stage Pin (Story S1.12 Step 1)" section of the
	 * baseline doc — the preserved previous-pin record, from its heading
	 * to the next top-level heading. Scoping keeps every assertion
	 * reading only the S1.12 record: the S1.13 record above it and the
	 * Pinned Versions table must never double-match.
	 */
	private function s1_12Section()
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
	 * Must Support: "Fix and record the exact target platform version and
	 * its required runtime version as the active project configuration"
	 *
	 * Manual Verification: "Inspect the active version configuration and
	 * project documentation" — asserted as the resolution record's static
	 * proxy: the exact target pair with its official provenance.
	 */
	public function testResolutionRecordCarriesExactOfficialTargetAndSourceDate()
	{
		$section = $this->s1_13Section();

		// Exactly one upgrade-target row in the resolution record's table,
		// version and source cells captured separately.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*Elgg core \(upgrade target\)\s*\|\s*([^|]+?)\s*\|\s*([^|]+?)\s*\|/m', $section, $matches),
			'Expected exactly one "Elgg core (upgrade target)" row in the S1.13 Step 1 resolution record'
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

		// The official source: the core pin is grounded in the project's
		// tech-stack documentation (Packagist-grounded during story
		// analysis) with its resolution date.
		$this->assertStringContainsString(
			'docs/tech_stack.md',
			$matches[2][0],
			'The core row does not cite docs/tech_stack.md as its source'
		);
		$this->assertSame(
			1,
			preg_match('/Packagist-grounded,\s*' . self::CORE_RESOLUTION_DATE . '/', $matches[2][0]),
			'The core row does not record the Packagist grounding with its resolution date'
		);

		// Exactly one runtime row in the resolution record's table.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*PHP runtime\s*\|\s*([^|]+?)\s*\|\s*([^|]+?)\s*\|/m', $section, $runtimeMatches),
			'Expected exactly one "PHP runtime" row in the S1.13 Step 1 resolution record'
		);

		// The runtime pin is recorded at its exact version.
		$this->assertSame(
			self::PINNED_RUNTIME_VERSION,
			trim($runtimeMatches[1][0]),
			'The recorded runtime pin does not match the exact resolved version'
		);
		$this->assertDoesNotMatchRegularExpression(
			'/[<>*~^|,]/',
			trim($runtimeMatches[1][0]),
			'The recorded runtime pin must be an exact pin with no open-ended range'
		);

		// The runtime row's source: the user-directed newest-exact-tag
		// rationale, the Docker Hub tag-listing date, the floating-tag
		// exclusion, and the pinned base-image digest.
		$runtimeSource = $runtimeMatches[2][0];

		$this->assertSame(
			1,
			preg_match('/User-directed\s+target/', $runtimeSource),
			'The runtime row does not record the user-directed target rationale'
		);
		$this->assertSame(
			1,
			preg_match('/newest\s+exact\s+tag/', $runtimeSource),
			'The runtime row does not record the newest-exact-tag rationale'
		);
		$this->assertSame(
			1,
			preg_match('/Docker\s+Hub\s+tag\s+listing,\s*' . self::RUNTIME_RESOLUTION_DATE . '/', $runtimeSource),
			'The runtime row does not record the Docker Hub tag-listing date'
		);
		$this->assertSame(
			1,
			preg_match('/floating\s+`latest`\/`8\.5`\s+excluded/', $runtimeSource),
			'The runtime row does not record the floating-tag exclusion'
		);
		$this->assertStringContainsString(
			self::RUNTIME_BASE_DIGEST,
			$runtimeSource,
			'The runtime row does not cite the pinned base-image digest'
		);
	}

	/**
	 * Must Support: "Fix and record the exact target platform version and
	 * its required runtime version as the active project configuration"
	 *
	 * Gap-scoped: the exact values and provenance are Test 1's coverage;
	 * this test asserts the requirement declaration and the satisfaction
	 * decision only — and re-derives the verdict from the record's own
	 * cells, so a record claiming satisfaction for an unsatisfiable pair
	 * fails.
	 */
	public function testResolutionRecordRecordsRuntimeRequirementAndSatisfaction()
	{
		$section = $this->s1_13Section();

		// The runtime row's version and source cells, captured separately.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*PHP runtime\s*\|\s*([^|]+?)\s*\|\s*([^|]+?)\s*\|/m', $section, $matches),
			'Expected exactly one "PHP runtime" row in the S1.13 Step 1 resolution record'
		);
		$versionCell = trim($matches[1][0]);
		$sourceCell = trim($matches[2][0]);

		// The exact requirement the release declares is recorded in the
		// row's source cell.
		$this->assertSame(
			1,
			preg_match('/elgg\/elgg\s+' . preg_quote(self::PINNED_UPGRADE_TARGET, '/') . '\s+requires\s+`php\s+>=\s+8\.3`/', $sourceCell),
			'The runtime row does not record the exact requirement the release declares'
		);

		// The record answers the decision question explicitly.
		$this->assertStringContainsString(
			'satisfied',
			$sourceCell,
			'The runtime row does not state the satisfaction verdict explicitly'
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
			preg_match('/`php\s+>=\s+(\d+\.\d+)`/', $sourceCell, $required),
			'The runtime row source cell does not record the declared requirement'
		);
		$this->assertTrue(
			version_compare($pinned[1], $required[1], '>='),
			'The resolution record claims satisfaction, but the recorded pair does not satisfy it: '
			. $pinned[1] . ' vs ' . $required[1]
		);
	}

	/**
	 * Must Support: "Preserve the previous upgrade step's version pin as
	 * a documented reference point"
	 *
	 * Gap-scoped: the S1.12 record's own values (6.3.10, 8.2.21, source,
	 * date, rationale) are BaselineUpgradeResolutionTest's coverage and
	 * are never re-asserted here; this test asserts the supersession
	 * marker and the preserved-vs-active distinctness only.
	 */
	public function testPreservedS1_12RecordIsMarkedSupersededAndDistinctFromActivePin()
	{
		$preserved = $this->s1_12Section();

		// The supersession marker: the S1.12 record is preserved as the
		// resolution record, superseded by this hop's Step 1 pin.
		$this->assertSame(
			1,
			preg_match('/Superseded\s+as\s+the\s+active\s+pin\s+by\s+Story\s+S1\.13\s+Step\s+1/', $preserved),
			'The S1.12 record does not carry the supersession marker naming Story S1.13 Step 1'
		);
		$this->assertSame(
			1,
			preg_match('/preserved\s+as\s+the\s+resolution\s+record\s+for\s+the\s+fourth\s+hop/', $preserved),
			'The S1.12 record does not state it is preserved as the resolution record for the fourth hop'
		);

		// The preserved record is a record, not the active pin: its
		// upgrade-target value must differ from the active pin.
		$this->assertSame(
			1,
			preg_match_all('/^\|\s*Elgg core \(upgrade target\)\s*\|\s*([^|]+?)\s*\|/m', $preserved, $preservedMatches),
			'Expected exactly one "Elgg core (upgrade target)" row in the S1.12 Step 1 resolution record'
		);
		$preservedTarget = trim($preservedMatches[1][0]);

		$activePin = $this->activeCorePin();

		$this->assertNotSame(
			$preservedTarget,
			$activePin,
			'The preserved resolution record must not be confused with the active pin'
		);
	}

	/**
	 * Must Support: "Keep project version documentation and compatibility
	 * records aligned with the updated target versions"
	 *
	 * Gap-scoped: docs/tech_stack.md is the compatibility record the
	 * step's Must Support names; no suite asserts its version alignment
	 * (the 'tech_stack' search hit, DroppedPluginsDispositionTest, asserts
	 * plugin dispositions only). Sections are read in isolation so the
	 * assertions never double-match other sections' version strings.
	 */
	public function testTechStackCarriesUpdatedPairInCoreTechnologyAndMatrix()
	{
		$techStack = $this->techStackDoc();

		// The Core Technology section records the updated pair with the
		// raise provenance (from-version and date for each).
		$coreTech = $this->docSection($techStack, 'Core Technology');
		$this->assertNotSame('', $coreTech, 'docs/tech_stack.md lacks a "Core Technology" section');

		$this->assertSame(
			1,
			preg_match('/elgg\/elgg\s+' . preg_quote(self::PINNED_UPGRADE_TARGET, '/') . '\s+\(raised\s+from\s+7\.1\.0\s+' . self::CORE_RESOLUTION_DATE . '/', $coreTech),
			'The Core Technology section does not record the updated core version with its raise provenance'
		);
		$this->assertSame(
			1,
			preg_match('/PHP\s+' . preg_quote(self::PINNED_RUNTIME_VERSION, '/') . '\s+\(platform\s+pin;\s+raised\s+from\s+8\.2\.21\s+' . self::RUNTIME_RESOLUTION_DATE . '/', $coreTech),
			'The Core Technology section does not record the updated runtime version with its raise provenance'
		);

		// The compatibility matrix header carries the updated pair as its
		// column headers.
		$matrix = $this->docSection($techStack, 'Compatibility Matrix');
		$this->assertNotSame('', $matrix, 'docs/tech_stack.md lacks a "Compatibility Matrix" section');

		$this->assertSame(
			1,
			preg_match('/^\|\s*Dependency\s*\|\s*elgg\/elgg\s+' . preg_quote(self::PINNED_UPGRADE_TARGET, '/') . '\s*\|\s*PHP\s+' . preg_quote(self::PINNED_RUNTIME_VERSION, '/') . '\s*\|/m', $matrix),
			'The compatibility matrix header does not carry the updated pair as its column headers'
		);

		// The pair's own matrix row records the core's runtime requirement.
		$this->assertSame(
			1,
			preg_match('/^\|\s*elgg\/elgg\s+' . preg_quote(self::PINNED_UPGRADE_TARGET, '/') . '\s*\|.*requires\s+`php\s+>=\s+8\.3`/m', $matrix),
			'The compatibility matrix does not record the core pair row with its runtime requirement'
		);
	}
}
