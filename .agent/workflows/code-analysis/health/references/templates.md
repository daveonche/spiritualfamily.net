# Templates: Codebase Health Check

## Tool availability in the aider container

| Category | Tool | In container |
| :--- | :--- | :--- |
| Tests | `pytest` | Yes |
| Shell lint | `shellcheck` | Yes |
| Workflow lint | `actionlint` | Yes |
| Security scan | `semgrep`, `bandit` | Yes |
| Type check | `tsc` | No |
| Lint | `biome`, `eslint`, `ruff` | No |
| Dead code | `knip` | No |

## Root AGENTS.md config template

Add or update this section in the project root `AGENTS.md` after the user approves the detected commands:

```markdown
## Health Stack

- typecheck: <command or none>
- lint: <command or none>
- test: <command or none>
- deadcode: <command or none>
- shell: <command or none>
```

## Tool capture pattern

Run each tool through the log redirect pattern from `.agent/AGENTS.md`, keeping the full output in `.log/` and showing only the status line and the failure tail.

## Dashboard template

```text
CODE HEALTH DASHBOARD
=====================

Project: <project name>
Branch:  <current branch>
Date:    <today>

Category      Tool              Score   Status     Duration   Details
----------    ----------------  -----   --------   --------   -------
Type check    <tool>            10/10   CLEAN      3s         0 errors
Lint          <tool>             8/10   WARNING    2s         3 warnings
Tests         <tool>            10/10   CLEAN      12s        47/47 passed
Dead code     <tool>             7/10   WARNING    5s         4 unused exports
Shell lint    shellcheck        10/10   CLEAN      1s         0 issues

COMPOSITE SCORE: <score> / 10
Coverage: <checked>/<total> categories checked
Checked: <list>
Unavailable: <list or none>

Duration: <total>s
```

## Trend template

```text
HEALTH TREND (last 5 runs)
==========================
Date          Branch         Score   TC   Lint  Test  Dead  Shell
----------    -----------    -----   --   ----  ----  ----  -----
2026-12-03    main           9.1     10   8     10    7     10

Trend: <IMPROVING | DECLINING | STABLE> (<delta> since last run)
```

## Recommendations template

```text
RECOMMENDATIONS (by impact)
===========================
1. [HIGH] <summary> (<Category>: <score>/10, weight <weight>%)
   Run: <command>
```
