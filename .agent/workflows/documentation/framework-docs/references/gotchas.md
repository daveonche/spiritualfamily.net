# Framework Documentation Gotchas

Load this file before starting `#generate-framework-docs`,
`#update-framework-docs`, or `#generate-plantuml-diagram`.

## Documentation Distillation Gotchas

- Rendered documentation websites frequently sit behind a Cloudflare bot
  challenge; automated fetches of those pages fail with 404 or return a
  challenge page. Always translate a docs site URL into its raw source URL
  in the framework's GitHub repository before fetching.
- Never guess a raw file path or ref. Resolve paths first with the contents
  API or the saved baseline listing; a wrong guess produces a silent 404.
- Pin one ref (branch or tag) for the entire run and record it in the index;
  mixing refs across topics yields inconsistent documentation.
- Diff by `sha`, not `size`: sizes can coincide across revisions; the `sha`
  is the content identity. Renames surface as a removed plus added pair.
- The baseline listing refreshes only at the end of an update run; after an
  interrupted run, diffing again flags already updated topics, so verify
  the index status before distilling again.
- Dir entries in a contents listing are not leaf topics; enumerate each with
  the same contents API call (path substituted) before diffing or distilling
  their contents.
- Fetched raw sources and `.fresh.json` working files stay uncommitted; only
  distilled files, the index, and the baseline listing are committed.
- Large source pages must be split into a main file plus category files; a
  single oversized topic file defeats the directory architecture and bloats
  context on load.
- On a ref bump, `upgrade-notes/<from>-to-<to>.md` files (named after the
  official upgrade notes page slugs) drive the topic updates; load every
  file covering the hops crossed, and fall back to the official upgrade
  notes page when a hop file is missing.

## PlantUML Diagram Gotchas

- PlantUML themes (for example, `!theme plain`) may not be available in all
  PlantUML renderers or versions. Verify the selected theme is supported by
  the user's rendering environment.
- PlantUML rendering can vary between versions. If the user reports
  rendering issues, ask them to confirm their PlantUML version and adjust
  syntax accordingly.
- Component, class, or actor names that contain special characters may need
  to be quoted or escaped in PlantUML. Check names carefully before
  finalizing.
