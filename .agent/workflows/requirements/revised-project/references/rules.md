# Requirements Revision Consolidated Rules

Load this file for the complete operational rules governing `$requirements-revised-project`.

## Core Workflow Rules

- **Mode discipline:** Run Steps 1 through 4 in `/ask` mode. Request `/code proceed` only in Step 5 when the user approves writing changes to disk.
- **Stop at every gate:** Never skip a `[STOP]` gate or assume a user selection, wording, or save approval.
- **Context verification:** Verify the target requirements file by quoting a distinctive line verbatim from context. If absent, run a bounded directory listing first, then request the file with `/read-only`.
- **Clarity and testability:** Every revised or added requirement must be unambiguous and testable. Propose a concrete rewrite and reconfirm when validation fails.
- **Impact check:** Check dependencies and cross references before confirming any revision, removal, or addition.
- **Sequential renumbering:** After all changes are confirmed, renumber remaining and added items sequentially (`REQ-1`, `REQ-2`, ...) and group them cleanly by category.

## Placeholder Convention

Bracketed items inside templates (such as `[Category]`, `[Requirement]`, and `[requirements file path]`) are placeholders to resolve from session context, never literal output. Structural markers such as `[STEP n]` and `[STOP - ...]` are output as written.

## Scope Boundary

This workflow is a standalone utility outside both workflow chains. Keep requirement changes inside `project-scaffolding-chain` or `post-scaffolding-chain` within those chains' own phases.
