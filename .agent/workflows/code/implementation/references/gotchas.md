# Implementation Gotchas

Load this file before starting `[STEP 1]`.

- **Context check:** Never assert a file's presence or freshness from transcript recall (Critical Rule 3 in `.agent/AGENTS.md`); when unsure whether a required file is loaded or current, request it via `/read-only` — re-loading is cheap and idempotent.
- **New dependencies:** Never assume uncovered functionality is covered by existing dependencies. STOP and invoke `$code-dependency-management`.
- **Sequential order:** Never skip steps or implement them out of order; subsequent steps must be explicitly reviewed when reached.
- **Verification:** Always verify prerequisites before implementing a step.
- **Trusted outcomes:** Never assert or assume a verification result yourself; during the Guided Verification walkthrough, a step's outcome counts as confirmed only when the user confirms it.
