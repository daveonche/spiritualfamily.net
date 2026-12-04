# Implementation Status Analysis Gotchas

Load this file before starting `#analyze-impl`.

- Never mark a feature as Partially Implemented unless there is source evidence in at least one project file.
- Preserve the existing `docs/implementation_status.md` history; update only the sections that have changed, and only when explicitly requested.
- Stay in `/ask` mode during analysis. Switch to `/code` mode only when saving the approved report.
- Use `/read-only` or `/add` to load missing source, config, or script files before continuing analysis.
- STEP 1 context verification is user-confirmed (Critical Rule 3): fill the ✓/✗ response only from files the user named or that were added this session, never from transcript recall. Default locations (`docs/requirements/`, `docs/sprints/`, `docs/tech_stack.md`) are stated expectations; only ask for actual paths when a default is missing or the user indicates the locations changed.
- The report's `Next workflow step:` footer is conditional on sprint state: `$planning-story-analysis S<X.Y>` (first open story) when the latest sprint still has open stories; `$planning-sprint-story` only when every story in it is fully implemented.
