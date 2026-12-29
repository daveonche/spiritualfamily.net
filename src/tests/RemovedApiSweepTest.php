<?php

declare(strict_types=1);

/**
 * Guard: no removed Elgg API callsites remain in the six manual plugins.
 *
 * Story S1.17 Step 7: a repeatable check enumerating removed API names across
 * all six manual plugins must report zero matches. Comments are ignored
 * (token_get_all strips T_COMMENT/T_DOC_COMMENT while preserving line
 * numbers), so documentation that merely mentions a removed API does not fail
 * the check.
 */
class RemovedApiSweepTest extends \PHPUnit\Framework\TestCase {

	/**
	 * The six manual plugins provisioned for this site.
	 */
	const PLUGINS = [
		'sbw_campaigns',
		'tidypics',
		'videos',
		'hypepayments',
		'hypecountries',
		'hypepaypalpayments',
	];

	/**
	 * APIs removed from Elgg (3.x-7.x) that must not be called anywhere in the
	 * six manual plugins.
	 */
	const REMOVED_FUNCTIONS = [
		'register_error',
		'system_message',
		'forward',
		'gatekeeper',
		'elgg_trigger_plugin_hook',
		'elgg_instanceof',
		'elgg_define_js',
		'elgg_require_js',
		'add_to_river',
		'elgg_load_library',
		'elgg_register_library',
		'elgg_register_page_handler',
		'elgg_pop_breadcrumb',
	];

	/**
	 * Removed class/interface references.
	 */
	const REMOVED_CLASSES = [
		'Elgg\\Hook',
	];

	/**
	 * @return string Absolute path to src/mod
	 */
	private function modDir(): string {
		return dirname(__DIR__) . '/mod';
	}

	/**
	 * @return string[] Absolute paths of every scanned PHP file
	 */
	private function phpFiles(): array {
		$files = [];
		foreach (self::PLUGINS as $plugin) {
			$pluginDir = $this->modDir() . '/' . $plugin;
			$this->assertDirectoryExists($pluginDir, "Plugin directory {$plugin} is missing");
			$iterator = new \RecursiveIteratorIterator(
				new \RecursiveCallbackFilterIterator(
					new \RecursiveDirectoryIterator($pluginDir, \FilesystemIterator::SKIP_DOTS),
					function (\SplFileInfo $current) {
						return $current->getFilename() !== 'vendor';
					}
				)
			);
			foreach ($iterator as $file) {
				/* @var $file \SplFileInfo */
				if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
					$files[] = $file->getPathname();
				}
			}
		}
		sort($files);
		return $files;
	}

	/**
	 * Strip comments from PHP source while preserving line count so reported
	 * line numbers match the original file.
	 */
	private function stripComments(string $source): string {
		$code = '';
		foreach (token_get_all($source) as $token) {
			if (is_array($token)) {
				if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
					$code .= str_repeat("\n", substr_count($token[1], "\n"));
					continue;
				}
				$code .= $token[1];
			} else {
				$code .= $token;
			}
		}
		return $code;
	}

	/**
	 * @return string[] "path:line: match" for every match
	 */
	private function findMatches(string $pattern): array {
		$matches = [];
		foreach ($this->phpFiles() as $file) {
			$source = file_get_contents($file);
			$lines = explode("\n", $this->stripComments((string) $source));
			foreach ($lines as $index => $line) {
				if (preg_match($pattern, $line, $m)) {
					$matches[] = sprintf('%s:%d: %s', $file, $index + 1, $m[0]);
				}
			}
		}
		return $matches;
	}

	public function testSixManualPluginsArePresent(): void {
		foreach (self::PLUGINS as $plugin) {
			$this->assertDirectoryExists($this->modDir() . '/' . $plugin, "Plugin directory {$plugin} is missing");
		}
	}

	public function testNoRemovedFunctionsAreCalled(): void {
		$names = implode('|', array_map(function ($name) {
			return preg_quote($name, '/');
		}, self::REMOVED_FUNCTIONS));
		$pattern = '/(?<!->)(?<!::)(?<![_a-zA-Z0-9])(' . $names . ')\s*\(/';
		$matches = $this->findMatches($pattern);
		$this->assertSame([], $matches, "Removed Elgg API callsites found:\n" . implode("\n", $matches));
	}

	public function testNoRemovedClassesAreReferenced(): void {
		$names = implode('|', array_map(function ($name) {
			return preg_quote($name, '/');
		}, self::REMOVED_CLASSES));
		$pattern = '/(?<![A-Za-z0-9_])(' . $names . ')\b/';
		$matches = $this->findMatches($pattern);
		$this->assertSame([], $matches, "Removed Elgg classes referenced:\n" . implode("\n", $matches));
	}
}
