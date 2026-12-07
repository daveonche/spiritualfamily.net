# Dependency Management Rules

Consolidated rules for the dependency management workflow. The core `SKILL.md` points here.

- Check the Conventions Reference Routing table in `.agent/AGENTS.md` before creating or editing any file.
- Follow each step in order and stop at every `[STOP]` gate for user interaction.
- Verify required context items (sprint stories and project dependency file) with a verbatim quote of a distinctive line; never ask the user to name or confirm loaded files (Critical Rule 3). If an item is missing, emit a bounded listing of its expected location first, then ask the user to add it with `/read-only` and wait.
- Treat existing dependencies as fixed, immutable requirements; never analyze or suggest changes to them.
- Suggest only exact versions for new dependencies, never version ranges.
- Gather concrete compatibility evidence with the ecosystem commands in `references/templates.md` and cite the output before concluding compatibility.
- Verify every candidate dependency against the runtime environment, all existing dependencies, and required peer dependencies. Try older stable exact versions if conflicts appear, and reject any dependency that cannot work without changing existing dependencies.
- Loop through Step 4 review until the user replies `approved`.
- Always generate the documentation report in Step 5; generate dependency file updates only when at least one new dependency is approved (otherwise follow the explicit no-op path and state that no dependency file updates are needed).
- Ask for a custom report path in Step 6 (defaulting to `docs/dependencies/S<X.Y>-dependencies.md`), output the Step 6 handoff text verbatim, and verify updates with the project's dependency manager before returning to `$code-implementation S<X.Y> [step-number]`.
- Keep `#manage-dependencies`, `#dependency-status`, `$code-dependency-management`, and `$code-dependency-status` consistent across the workflow.
