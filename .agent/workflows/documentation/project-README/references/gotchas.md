# Gotchas: Project README Generator

Read these points before starting:

- **Preserve manual content:** Keep badges, custom operational notes, release guidance, and team sections when updating an existing `README.md`.
- **Use full `.agent/` paths:** Every `/read-only` and `/drop` command for this pack must include `.agent/`:
  - `/read-only .agent/workflows/documentation/project-README/SKILL.md`
  - `/drop .agent/workflows/documentation/project-README/SKILL.md`
- **No placeholder commands:** Extract real commands from package files, scripts, or root `AGENTS.md`. Never invent flags or leave placeholders behind.
- **Avoid duplicated recipes:** When two sections share the same setup steps (such as a virtual environment install), keep one canonical block and link to it from the second section so future edits cannot drift.
- **Load GFM conventions before editing:** Load `.agent/specs/references/github-flavored-markdown.md` before drafting or revising `README.md`.
