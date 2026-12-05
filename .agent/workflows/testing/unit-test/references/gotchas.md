# Unit Test Skill - Gotchas

- Never assume a testing environment is configured.
- Never assume test framework or patterns; verify project conventions first.
- Each testable story step must have its own dedicated tests, even if later steps modify the same code; skip unit tests for documentation only steps.
- Some steps are not unit testable; manual verification may be more appropriate.
- Apply the testability boundary: test what executes and what other tools parse or enforce, and leave human only prose (such as narrative markdown under `docs/`) for manual verification.
- Never write unit tests that assert prose wording or headings in documentation files; for machine checked prompt contracts, test only the parsed contract (such as sentinels or command mappings).
- Do not introduce new dependencies or edit files outside the target step's scope.
- Always require explicit user confirmation after test execution before proceeding.
- Test environment setup and dependency changes require pausing test generation and returning to it after configuration is complete.
- Existing tests should always be checked for coverage before writing new tests.
- File names and function signatures are not coverage evidence; only file contents are. Enumerate candidate suites with a search over the test directory, then read every hit before ruling on overlap.
- Scope tests strictly to the current step's Must Support items; reject out-of-scope test suggestions.
