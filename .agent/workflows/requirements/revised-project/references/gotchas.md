# Requirements Revision Gotchas

Load this file before starting `$requirements-revised-project`.

- **Adding new requirements skips the Step 3 menu:** New requirements are requested in Step 2 and are not attached to an existing ID. Collect their details directly in Step 4 instead of showing the revise or remove options.
- **Validation failures require reconfirmation:** If a revised or added requirement is vague or untestable, propose one concrete rewrite and get user confirmation before accepting it.
- **Renumber only at the end:** Keep original requirement IDs stable while discussing changes in Steps 2 through 4 so dependency checks stay unambiguous. Renumber sequentially only in Step 5 after every change is confirmed.
- **Check hidden dependencies on removal:** Removing a requirement can break downstream functional or security requirements. Always inspect references across the whole document before confirming a removal.
- **Verify loaded files by quote:** Confirm the target requirements file by quoting a distinctive line verbatim from context rather than asking the user what is loaded.
- **Standalone scope:** Do not invoke this pack inside a workflow chain. Requirement changes inside `project-scaffolding-chain` or `post-scaffolding-chain` belong to that chain's own phases.
