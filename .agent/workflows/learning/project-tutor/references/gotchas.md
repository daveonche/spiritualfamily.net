# Gotchas: AI Code Tutor

Read these points before starting a tutorial session:

- **Whole repository loads burn tokens:** Never recommend `/read-only .` for a medium or large repository. Map tracked files with one bounded listing command first, then load only 3 to 5 critical entry files for the overview.
- **Directory adds may fail:** If aider cannot add a directory path, emit a bounded `git --no-pager ls-files <dir>` listing and request individual files instead.
- **Mode drift before Quick Start:** Users sometimes reply `ready` while still in `/code` mode. If commands are needed (such as a bounded file listing), request `/code` and `run command` explicitly, then return to `/ask` for explanations.
- **Context bloat across deep dives:** Always run the Context Hygiene sweep before adding the next component's files and propose dropping finished component files in one `/drop` line.
- **Unloaded file speculation:** Base every explanation, code example, and optimization idea strictly on loaded files. If a detail lives in an unloaded file, say so honestly instead of guessing.
