# Scaffolding Sprint Story Gotchas

Load this file before starting `$planning-scaffolding-sprint-story`.

- Exact versions must be pinned before implementation. Any version marked "latest stable" must be explicitly flagged for pinning.
- The story-analysis handoff requires `.agent/workflows/planning/story-analysis/SKILL.md` to be loaded first; do not assume it is already in context.
- `/read-only` and `/drop` commands must be output inline as part of a sentence. Never execute these commands yourself.
- The story template lives in `references/story-template.md`; load it only when needed to conserve context.
- For frontend projects, the approved design artifact (default `docs/architecture/frontend_design.md`) is a required Phase 5 input per the scaffolding chain; verify it in [STEP 1] before generating stories.
