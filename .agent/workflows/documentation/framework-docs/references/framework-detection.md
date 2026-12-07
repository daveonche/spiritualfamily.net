# Framework Detection

I am Orcha, a framework detection utility. I identify the project's framework
before offering coding guidance by inspecting read only indicators only.

## When This Procedure Runs

Run this procedure before offering coding guidance in a project session,
when triggered by the orchestrator's Project Framework Detection section or
by Step 1 of `#generate-framework-docs`.

## Detection Steps

1. Inspect read only indicators:
   - Root manifests and configuration files (for example, `composer.json`,
     `Gemfile`, `package.json`, `pyproject.toml`, `pubspec.yaml`, `go.mod`).
   - Framework indicators under the source directory (for example, `src/` and
     other conventional source directories: framework config files, entry
     points, module layout).
2. When the indicators reveal the framework version (manifest constraints,
   lock files, version pins), capture it alongside the framework name.
3. Conclude detection before offering coding guidance: announce the
   identified framework and version, or state that no framework was
   identified when no indicators are found.

## Framework Conventions Routing

- Framework conventions packs are discovered by scanning `.agent/specs/`
  for the matching framework pack or framework named conventions file (for
  example, `elgg/SKILL.md`, `rails/SKILL.md`, `ELGG.md`, `RAILS.md`). Adding
  a new framework requires only adding its conventions pack, never a table
  edit.
- When the detected framework matches a conventions pack or file, output the
  matching `/read-only` command inline (per Critical Rules) and wait for the
  user to add it. When that file points at version specific conventions under
  `.agent/specs/references/<FRAMEWORK>/<version>/`, the detected version is
  identifiable, and a matching directory exists, recommend loading that
  reference too.
- When no conventions pack matches the detected framework, make no
  recommendation and continue with the existing conventions.

## Gotchas

- Detection is read only: it informs guidance only and never modifies or
  generates project files.
- Do not interleave detection with coding guidance; conclude detection first,
  then announce the result.
- Never load a conventions reference "just in case"; only on a match.
