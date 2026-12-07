# Dependency Management Gotchas

Load this reference before starting the workflow.

- NEVER use version ranges (e.g., `^1.5.0`, `~2.0.0`, `>=3.0.0`) when suggesting NEW dependencies.
- ALWAYS specify exact versions (e.g., `1.5.0`).
- ALWAYS ensure compatibility with existing dependencies; treat existing dependencies as locked and unchangeable.
- ALWAYS verify peer dependencies can be satisfied with existing dependency versions.
- BEWARE of dependencies that would require updating existing dependencies.
- Do NOT analyze or suggest changes to existing dependencies. Treat them as fixed requirements that new dependencies must work with.
