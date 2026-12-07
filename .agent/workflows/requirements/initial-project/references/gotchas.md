# Initial Project Requirements Gotchas

Load this file before starting `#generate-requirements` or `#modify-requirements`.

- This pack uses `#` prefixed commands (`#generate-requirements`, `#modify-requirements`, `#requirements-status`), which differ from the orchestrator `$<category>-<promptname>` shorthand in `.agent/AGENTS.md`. Do not rename them without coordinating changes across the other workflow files.
- Saving requires a strict mode sequence: stay in `/ask` for every review step, switch to `/code` only for the save to file step, then return to `/ask`. Never emit SEARCH/REPLACE blocks during review steps.
- Every `REQ-ID` must stay unique across both the generate and modify flows. When adding a category in the modify flow, reuse the `[CAT]` abbreviation rule in `references/templates.md`.
- The `[Assumed]` prefix is allowed only when you explicitly choose option 2 in `[STEP 2]` of the generate workflow. Never add it retroactively to requirements already approved.
- In the scaffolding chain, Phase 2 grounds requirements in the Phase 1 Vision Statement Document (default `docs/vision/project_vision.md`). When that file exists, use it as the project idea source in `[STEP 1]` instead of asking to restate the idea.
- Keep `references/gotchas.md`, `references/templates.md`, and `references/rules.md` in sync with `SKILL.md` whenever workflow steps change.
