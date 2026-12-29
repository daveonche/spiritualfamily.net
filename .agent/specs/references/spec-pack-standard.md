# Spec Pack Standard

Canonical layout and conventions for `.agent/specs/`: how framework and
technology conventions are organized so agents can discover and load
them mechanically. Load this reference before creating or editing
anything under `.agent/specs/` (see the Conventions Reference Routing
table in `.agent/AGENTS.md`).

Mechanical enforcement lives in `tests/test_s4_2_step1.py`: it
discovers packs structurally and applies the invariants below without
naming any framework. Keep the test and this document in sync.

## Directory layout

```text
.agent/specs/
├── <pack>/                     # one directory per framework/technology
│   ├── SKILL.md                # distilled entry point
│   ├── SKILL.meta.md           # metadata companion
│   ├── rules/                  # atomic conventions, one topic per file
│   └── references/             # narrative/deep supporting material
├── <NAME>.md                   # legacy flat framework file (migrate)
└── references/                 # cross-cutting file-type references
```

- Pack directories are lowercase-hyphenated (`elgg/`,
  `php-best-practices/`).
- A pack is any `.agent/specs/` subdirectory containing `SKILL.md`.
- `references/` at the top level is reserved for cross-cutting,
  file-type-matched references (routing-table targets); it is not a
  pack.
- A flat `<NAME>.md` participates in the standard when it declares
  itself delta conventions/guidance in its opening; migrate it to a
  pack (see below).

## SKILL.md skeleton

Fixed section order:

1. H1: `<Pack> Conventions`
2. Prose description, then `**Source:**` and `**Scope:**` lines
3. Convention Check Reminder line
4. `## Role` — persona and priorities
5. Detection / before-advising steps
6. Rules index — every rule file, one line each
7. References index
8. Language pack link (framework packs link their language pack)
9. Gotchas
10. How to use
11. Final line: `<!-- sentinel: specs/<pack> -->`

## SKILL.meta.md

Every `SKILL.md` has a sibling `SKILL.meta.md`, following the same
convention as `.agent/workflows/**/SKILL.meta.md`: purpose, SDLC phase,
complexity, usage guidelines, gotchas/sync notes, version, and a
validation checklist. Never duplicate `SKILL.md` content in the meta
file; increment Version and Last Updated after `SKILL.md` changes.

### Model and version rule (hard rule)

Every edit to a `SKILL.md` is paired with its sibling `SKILL.meta.md` in the same step. Before drafting the meta update:

1. Find the `LLM:` line under `## AI Assistant Compatibility`.
2. Take the model name from the user's statement in this session (for example, "Anthropic Claude Haiku 5.5"). If the user has not named the model, ask for it. Never guess it, and never copy a name from another file.
3. If the `LLM:` line differs from that name, replace it with the new name and keep the `Tested With: Aider` line.
4. Increment `Current Version` (patch segment for wording changes) and set `Last Updated` to the current date. Do both even when only the model changed.
5. Announce the change in the draft, for example: "Meta updated: LLM [previous model] to Anthropic Claude Haiku 5.5, Version 1.2.0 to 1.2.1, Last Updated 2026-12-03."

## rules/ and references/

- `rules/` holds atomic conventions, one topic per file; filenames
  mirror their source pages so upstream diffs map mechanically onto
  updates.
- `references/` holds narrative material: upgrade notes, version
  matrices, provenance manifests.
- Version-specific guidance lives in the pack's upgrade notes or
  version directories — never in per-version copies of the entry file.
- Upgrade notes drive `rules/` updates: when a note changes, update the
  affected rule files in the same change.
- Empty `rules/` or `references/` directories are kept in git with a
  `.gitkeep` file; remove it when the first content file lands.

## Source freshness

A pack distilled from upstream documentation must keep a
machine-readable provenance manifest under its `references/` (e.g.,
`source-listing-<version>.json`) naming the upstream version the
distillation covers. Its `SKILL.md` before-advising steps must include
a freshness check: before using any `rules/` topic, compare the
manifest's version against the latest stable upstream release; if a
newer stable exists, prompt to fetch that release's source listing and
refresh the affected `references/upgrade-notes/` and `rules/` files
before relying on them. `rules/` topics apply only to the latest
stable version the manifest records; the pack must direct
legacy-version work to its upgrade notes to upgrade to the latest
stable before any `rules/` topic is used.

Use the `$documentation-framework-docs` workflow
(`.agent/workflows/documentation/framework-docs/SKILL.md`) to run these
distillation tasks: `#generate-framework-docs` for an initial pack
distillation and `#update-framework-docs` to refresh `rules/`,
`references/upgrade-notes/`, and `references/source-listing-<version>.json`
when the freshness check finds a newer release.

## Live state (on-demand MCP)

Packs stay the source of truth for static conventions; MCP is used only
for live state or actions. Keep MCP servers off by default and prefer
direct CLI commands first. Rules and the pack coverage matrix live in
`.agent/specs/references/mcp-usage.md`.

When a pack has a verified MCP server:

- Add an optional `## Live state (on-demand MCP)` section in `SKILL.md`
  before the final sentinel line (omit it for CLI-first packs), naming
  `.log/<pack>-mcp.log`, the read-only vs mutating tool split, and the
  pack's MCP rule file.
- Capture raw MCP output in `.log/<pack>-mcp.log` via a one-shot bridge
  command under the `/code` gate and inspect only bounded summaries.
- Gate mutating calls behind explicit `[STOP]` confirmation and record
  them in the closing commit body.
- Keep `references/source-listing-<version>.json` for documentation
  freshness and MCP for runtime state; pair every `SKILL.md` edit with
  `SKILL.meta.md` per the Model and version rule above.

## Adding a pack

1. Create `<pack>/` with `SKILL.md`, `SKILL.meta.md`, `rules/`, and
   `references/` per this standard.
2. Add a routing row in `.agent/AGENTS.md` naming the pack's
   `SKILL.md`.
3. Framework packs link their language pack (for example, Elgg links
   `php-best-practices/SKILL.md`).
4. If the pack distills upstream documentation, use
   `$documentation-framework-docs` (`#generate-framework-docs` targeting
   `.agent/specs/<pack>/`) and add the provenance manifest and
   freshness check per Source freshness.
5. Run `python3 -m pytest tests/test_s4_2_step1.py`.

## Migrating a flat file

Follow the elgg migration pattern: `git mv` the content into the pack,
distill the flat file into `SKILL.md`, fix stale internal paths, delete
the flat file, and update the routing row.
