# Framework Documentation Consolidated Rules

Load this reference before running any workflow in this pack.

## Non Negotiable Principles

1. **Atomic steps**: one focused task per step (identify, locate, fetch,
   verify, distill, index, commit). Never combine tasks or batch multiple
   topics into one step.
2. **Mandatory live retrieval**: all documentation content is fetched live
   from the official source during the session. Training data memory is
   never a source of truth for API names, signatures, defaults, or
   structure.
3. **Strict pause and wait**: every step ends with `[STOP]`; proceed only on
   the exact user input the step requests.
4. **Structured directory architecture**: output lands in a predictable
   layout (index plus one file per topic, plus subdirectories for large
   topics) so future sessions load only what the task needs.
5. **Raw source fetching**: fetch content from raw file endpoints
   (`raw.githubusercontent.com`) or the GitHub contents API
   (`api.github.com`), never from rendered documentation pages behind a bot
   challenge.
6. **Baseline tracking**: a saved contents API listing
   (`source-listing-<ref>.json`, per file `name`/`sha`/`size`/`type`) is the
   authoritative diff baseline; updates diff a fresh listing against it.

## Placeholder Convention

Angle bracket items in commands and templates (`<org>`, `<repo>`, `<ref>`,
`<new-ref>`, `<docs-path>`, `<topic>`, `<FRAMEWORK>`, `<from>`, `<to>`) and
bracketed items in output templates (`[Component definitions]`,
`[Relationship definitions]`, `[completed steps]`, `[current task]`,
`[next tasks]`) are placeholders, not literal output. Replace each with the
actual value from the confirmed context before outputting any command or
template. Structural markers such as `[STEP n]` and `[STOP - ...]` are
output as written.

## Critical Rules

1. One task per step; never batch multiple topics into a single step.
2. Never author documentation content from training data memory; every claim
   traces to a source fetched live this session.
3. Fetch only raw sources (`raw.githubusercontent.com`, `api.github.com`);
   never scrape rendered docs pages behind bot protection.
4. Never guess paths or refs; resolve via the contents API or the saved
   baseline listing.
5. Diff updates by `sha` against the baseline listing; never assume what
   changed upstream.
6. Complete all planning before any file creation, generate files in `/code`
   mode only, wait for explicit mode changes, and never skip `[STOP]`
   points.
7. One commit per topic file; never commit fetched raw sources or working
   `.fresh.json` files. Split large topics and keep the index status
   truthful at every commit.
8. On ref bumps, load `upgrading.md` and check `upgrade-notes/` for every
   crossed hop before planning; flag missing hops instead of guessing.
9. Loop for feedback until explicit confirmation is received at each step.
10. For `#generate-plantuml-diagram`: run in `/ask` mode, ask multiple choice
    questions again with valid options on invalid input, verify loaded
    project files with verbatim quotes (Critical Rule 3), validate generated
    PlantUML syntax before presenting, and save only when the user gives a
    path.
