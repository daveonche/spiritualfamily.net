<?php

/**
 * Story S1.15 Step 4 — core notifications service check tests.
 *
 * The provisioning script must confirm the core notifications service
 * is available and enabled, and report an explicit pass/fail state for
 * that check (PS-1 baseline).
 */
class NotificationsServiceCheckTest extends \PHPUnit\Framework\TestCase
{
	private function scriptPath()
	{
		return dirname(__DIR__) . '/bin/provision_plugins.sh';
	}

	private function scriptContents()
	{
		$path = $this->scriptPath();
		$this->assertFileExists($path, 'Provisioning script missing at src/bin/provision_plugins.sh');
		$contents = file_get_contents($path);
		$this->assertNotFalse($contents, 'Provisioning script is not readable');
		return $contents;
	}

	/**
	 * Must Support: "A check that the core notifications service is
	 * available and enabled" — the script must boot the Elgg
	 * application and assert the notifications service instance.
	 */
	public function testScriptChecksNotificationsServiceAvailability()
	{
		$script = $this->scriptContents();

		$this->assertStringContainsString('check_notifications_service()', $script);
		$this->assertStringContainsString('internal_services->notifications', $script);
		$this->assertStringContainsString('NotificationsService', $script);
	}

	/**
	 * Must Support: "A check that the core notifications service is
	 * available and enabled" — enabled means at least one delivery
	 * method is registered on the booted service.
	 */
	public function testScriptChecksRegisteredDeliveryMethods()
	{
		$script = $this->scriptContents();

		$this->assertStringContainsString('elgg_get_notification_methods()', $script);
		$this->assertStringContainsString('no notification delivery methods are registered', $script);
	}

	/**
	 * Must Support: "A reported pass/fail state for that check" — the
	 * check must print an explicit result line for both outcomes.
	 */
	public function testScriptReportsExplicitPassFailState()
	{
		$script = $this->scriptContents();

		$this->assertStringContainsString("printf 'notifications: PASS\\n'", $script);
		$this->assertStringContainsString("printf 'notifications: FAIL: %s\\n'", $script);
	}

	/**
	 * Must Support: "A reported pass/fail state for that check" — a
	 * failing check must abort the provisioning run with a non-zero
	 * exit status rather than being swallowed.
	 */
	public function testScriptAbortsWhenNotificationsCheckFails()
	{
		$script = $this->scriptContents();

		$this->assertSame(
			1,
			preg_match('/if ! check_notifications_service; then\s+return 1\s+fi/', $script),
			'A failing notifications check must abort the run (return 1)'
		);
	}

	/**
	 * Must Support: "A reported pass/fail state for that check" — the
	 * simulated failure case: with a failing PHP interpreter, the
	 * check must report FAIL with the reason and exit non-zero.
	 */
	public function testSimulatedFailureReportsFailAndExitsNonZero()
	{
		if (!function_exists('exec')) {
			$this->markTestSkipped('exec() is not available to run the simulated failure case');
		}

		$scriptPath = $this->scriptPath();
		$this->assertFileExists($scriptPath);

		$tmpDir = sys_get_temp_dir() . '/notif-check-' . uniqid('', true);
		$this->assertTrue(mkdir($tmpDir, 0700), 'Could not create temp dir for the simulated failure');

		$fakePhp = $tmpDir . '/php';
		$this->assertNotFalse(
			file_put_contents($fakePhp, "#!/bin/sh\necho 'simulated failure' >&2\nexit 1\n"),
			'Could not write the fake php interpreter'
		);
		chmod($fakePhp, 0700);

		$command = sprintf(
			'PATH=%s:$PATH bash -c %s 2>&1',
			escapeshellarg($tmpDir),
			escapeshellarg('source ' . escapeshellarg($scriptPath) . '; check_notifications_service')
		);

		$output = [];
		$status = 0;
		exec($command, $output, $status);

		unlink($fakePhp);
		rmdir($tmpDir);

		$joined = implode("\n", $output);
		$this->assertNotSame(0, $status, 'A failing notifications check must exit non-zero');
		$this->assertStringContainsString('notifications: FAIL:', $joined);
		$this->assertStringContainsString('simulated failure', $joined);
	}
}
