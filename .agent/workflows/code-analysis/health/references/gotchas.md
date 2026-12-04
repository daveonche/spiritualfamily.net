# Gotchas: Codebase Health Check

- Tool output is only as good as the files in context. Add the source and test files before running tools.
- A zero error count with a non-zero exit code is not clean. Trust the exit code, then the count.
- Tools that are not in the aider container are not missing by mistake. Install them in the project, or accept SKIPPED.
- Do not fix issues during the health check. This workflow reports only.
- Never save the health report to a file without the user's approval.
