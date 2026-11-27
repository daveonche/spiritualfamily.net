# Core › Automation › Scheduled Tasks › Manage Tasks

Source: coollabsio/coolify-docs `content/docs/core/automation/scheduled-tasks/manage-tasks.mdx` @ main `4445fa9a`.

## Open a task

- Each application and service keeps its own scheduled tasks.
- Open the application or service > **Scheduled Tasks** > select the task; it opens in an **Edit scheduled task** modal on the resource's task list — **General** for configuration and enable/disable, **Executions** for recent runs and output, **Danger Zone** to delete. The address includes `task_uuid` while a task is open, so a link reopens that task on the list.

## Update configuration

- Change **Name**, **Schedule**, **Timeout (seconds)**, **Container** or **Service**, **Command**, and **Run in a shell** > click **Save changes**; Coolify validates the schedule before saving.
- After changing the command or target container, run the task manually and review its output before relying on the next scheduled execution.

## Enable or disable

- **Disable** stops future scheduled executions without deleting the configuration or its history; **Enable** restores scheduled runs.
- Disabling does not stop an execution that is already running.

## Automatic disable after repeated failures

- Coolify disables a task after 10 failures in a row when the first of them is more than 24 hours old — a short outage does not disable a frequently running task. The team gets one notification with the reason; the task page shows **Disabled because it keeps failing**. Fix the cause, then click **Enable** — enabling clears the reason and starts a new failure count.
- A run skipped because the resource has no running container does not count as a failure. Database backups, storage backups, and Docker cleanup are never disabled automatically.
- Failure notifications: the first failure notifies, then at most one notification per day while it keeps failing; the first successful run after a failure sends one "works again" notification to the same channels.
- API fields: `consecutive_failures`, `failing_since`, `disabled_reason` (cleared by enabling).

## Run a task now

- When the application or service is running, click **Execute now** to dispatch the task immediately.
- Manual execution uses the saved command, container, and timeout but does not change the task's next scheduled time.
- Select **Executions** and open the new record under **Recent executions** to verify the result; if **Execute now** is not shown, start the resource first.

## Delete

- WARNING: deletion is permanent — the configuration is removed from the resource and its execution history is no longer available from the dashboard. Disable the task instead if you may need it again.
- Open the task > **Danger Zone** > **Delete task** > enter the scheduled task name in the confirmation dialog > **Permanently delete**.
- The modal closes and the task disappears from the resource's **Scheduled Tasks** list; the deleted task no longer runs.

## Troubleshoot

- Saved task does not run on schedule → confirm the task is enabled, the application or service is running, and its server is validated and functional; if Coolify disabled the task because it kept failing, the task page shows the reason; compare **Schedule** with the cron-syntax rule and the server timezone.
- Execute Now runs the command in the wrong container → open the task and set **Container** or **Service** to the component that contains the command; save the change before running again.
- A task fails and its duration equals its timeout → the command did not exit before **Timeout (seconds)**; the execution shows **Failed** with `The command on the server timed out after <timeout> seconds.` even if the work was already done. Make sure the command exits when finished (no waiting for input, no foreground process); increase **Timeout (seconds)** if the task needs more time.
