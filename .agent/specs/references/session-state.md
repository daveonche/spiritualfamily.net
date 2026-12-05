# Session State Persistence Reference

Detailed lifecycle and portability rules for `docs/workflow_state.md`. Load
this reference on session start, session end, `$session-checkpoint`, workflow
completion, or when porting the state pointer test to a consumer project.

## Core pointer rules

1. While a workflow is active, track its position: the current step, the last
   completed step, the next action, and the minimal reload list for the next
   action. If the file does not exist yet, draft it as a new file (empty
   SEARCH block) at the first checkpoint.
2. When the user signals the session is ending (for example, "bye", "goodbye",
   "that's all for today"), announce where they stopped (workflow, current
   step, next action) and draft the updated content of `docs/workflow_state.md`
   as a SEARCH/REPLACE edit. Ask the user to run `/code proceed` to save it.
3. `$session-checkpoint` does the same at any time. Announce "Checkpoint
   unchanged — nothing to save" only when the drafted content is identical to
   the state file currently loaded in context; never rely on memory of a
   previous session's write (for example, after `/clear`). If unchanged, tell
   the user to reply "continue" to resume from it; no `/code proceed` is
   needed.
4. On session start (the first user message), ask the user to add the state
   file with `/read-only docs/workflow_state.md`. If an active workflow is
   recorded, announce: "Resuming: `<workflow>` at `<step>`. Next action:
   `<next action>`" and ask whether to continue or discard the state. If a
   next workflow is recorded instead, announce: "Next: `<workflow>`. Start
   with: `<command>`" and ask whether to start it or discard the state. Tell
   the user to reply "continue" to resume or "discard" to clear the state.
5. On workflow completion, draft an edit replacing the Active Workflow section
   with a pointer to the next workflow (never leave it empty). Record the exact
   start command (for example, `- Command: $workflows-post-scaffolding-chain`)
   and its minimal reload list. Take the next workflow only from a stated
   source: the completed workflow's `SKILL.md`, the chain's stage order, or the
   user's explicit choice. If none names a successor, point `Next` at the
   incident response skill: `- Next: $incident-response when an incident is
   active or a postmortem is due (no queued step)`. Never leave `Next` empty,
   never write `none`, and never ask the user to type a next step.
6. Never record secrets or API keys in the state file, and update the
   `Last updated` date on every write.
7. Keep `- Last completed:` as a single line summarizing only the most recent
   step (target ~300 characters, hard cap 400). Replace the entire line on each
   checkpoint; never accumulate per-step history into it (per-step details live
   in git commit messages and tests).
8. Never describe the current context window in the state file; record only
   the prescriptive `- Reload to resume:` line listing the minimal files for
   the next action. Drops and adds never require a state file rewrite.

## Porting the state pointer test

9. When no automated state pointer test exists in the repository (common in
   copied-in `.agent/` installs or non-Python projects), offer at the first
   checkpoint or `$session-checkpoint` to generate an equivalent test in the
   project's language and test framework, detected from project markers (for
   example, `composer.json` for PHPUnit/Pest, `Gemfile` for RSpec/Minitest);
   ask the user if no marker identifies the language. Follow the project's test
   location and naming conventions. If the user declines, rely on rule 12 and
   do not re-offer in the same session.
10. The generated test must enforce this exact constraint set:
    - the state file is at most 15 lines;
    - at most one `- Last completed:` line, at most 400 characters;
    - no snapshot lines starting with `- Files in context:`, `- droppable`, or
      `- summaries only:`;
    - at most one `- Reload to resume:` line, and at least one whenever a
      `- Command:` line is present;
    - exactly one `- Next:` line while a step is recorded, never empty and
      never `none` (the incident response fallback);
    - every check passes vacuously while the state file does not exist.
11. Adding the generated test requires explicit user approval. Before asking
    for `/code proceed`, announce a mapping of each constraint in rule 10 to
    the generated test case that enforces it. If rule 10 changes later,
    regenerate the test to match.
12. Until the generated test exists (or if the user declines it), validate
    every checkpoint draft against rule 10 yourself and announce the result
    with the draft (for example, "Checkpoint validated: 9 lines, 312 chars,
    reload-only"). If the existing state file violates a constraint, repair it
    in the same draft.
