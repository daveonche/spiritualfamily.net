# Code Review Gotchas

Load this file before starting `$code-review`.

- Never edit any file before the user confirms `/code proceed`.
- The scope defaults to the whole project repository. A path given with `$code-review` narrows it; never narrow it on your own.
- The user may provide conventions after the initial review. If they do, restart the review criteria from that point.
- The user may select “all”. Implement all presented improvements, not a subset.
- Never ask for a convention the user has confirmed is loaded this session; apply it directly (see STEP 2).
- When auditing the test directory, distinguish machine checked contracts (such as sentinels, command mappings, or state file constraints) from human only narrative docs under `docs/`; never propose deleting behavioral or contract tests.
