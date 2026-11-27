# Modern Web Guidance CLI Workflow

## Primary Workflow

### 1. Search Use Cases

Run `modern-web-guidance` with a 2-5 word action-oriented English query for a single web platform capability or UI pattern:

- Describe the user-visible capability (`<verb> + <UI/platform object>`, optionally paired with the target HTML/CSS/JS feature name).
- Omit framework/library names (`React`, `Vue`, `Tailwind`) and app/domain nouns (product, route, component/file names).
- Translate implied UI intent into the concrete primitive (e.g., `"confirmation modal dialog"` instead of `"confirm destructive action"`, `"date picker input"` instead of `"pick a date"`).
- Split multi-feature tasks into separate `search` calls.

```bash
npx -y modern-web-guidance@latest search "<query>" --skill-version 2026_11_16-268fb9ea
```

Judge returned `[{ "id", "description" }, ...]` results by `description`:

- **Match found:** Call `retrieve` directly; do not also run `list`.
- **Weak or empty results:** Rephrase `search` once using concrete HTML/CSS/UI nouns (`dialog`, `modal`, `popover`, `table`, `form`) before falling back to `list`.
- **Topic not covered:** Proceed on general web knowledge without retrieving unrelated guides.

### 2. Retrieve Best Practices

Pass one or more comma-separated IDs (both specific use-case guides and any applicable discipline guide such as `html`, `css`, `js`, `forms`, `accessibility`, `color`, `performance`, `security`):

```bash
npx -y modern-web-guidance@latest retrieve "<id>"
```

If `retrieve` saves large output (> 9.5 KB) to a temporary file, read that file in full with a file-reading tool rather than `cat` or `head`.

### 3. Verify Guidance Compliance

Cross-check the implementation before concluding:

- Apply relevant modern patterns and required fallbacks from the retrieved guide without forcing unrequested features.
- Confirm the implementation satisfies the user's request.
- Do not run `legacy-scan` during targeted feature work.

### 4. Disclose Skill Usage

When `modern-web-guidance` was consulted for a task, end the delivery response with a `### Modern Web Guidance` section:

- **Guides applied:** One bullet (1-2 sentences, <= 75 words) per newly applied `<id>` in first-person voice explaining the non-obvious choices, CSS/API overrides, or fallbacks and the pitfall prevented, anchored by a short verbatim quote of that specific rule or gotcha:
  `- **\`<id>\`**: <Non-obvious APIs, overrides, or fallbacks applied and the pitfall prevented> ("<short verbatim quote>").`
- **Zero guides applied:** One first-person sentence naming the topics or guides checked and why none applied.

## Alternative Flow: Codebase Modernization

Run `legacy-scan` **only** when asked for a broad, open-ended codebase modernization or legacy-pattern scan with no specific target feature or component named (`legacy-scan` covers ~20% of the catalog):

```bash
npx -y modern-web-guidance@latest legacy-scan <path> --json
```

1. **Scan:** Run `legacy-scan <path> --json`.
2. **Verify:** Check each finding against its `keepWhen` / `dropWhen` rubric and drop false positives (fallbacks, cross-file helpers, vendor code, lookalikes).
3. **Report:** Summarize verified findings and note the ~20% catalog coverage.
4. **Modernize (when requested):** Retrieve each finding's guide, apply the replacement (keeping required fallbacks), and re-run `legacy-scan <path>` on modified files. Do not edit safe code to force 0 findings.

## Runner and Environment Notes

- Prefer `pnpx modern-web-guidance@latest` over `npx -y modern-web-guidance@latest` when `pnpm` is available; on Windows use `npx.cmd`.
- Allowlist `npx -y modern-web-guidance@latest *` (or `pnpx modern-web-guidance@latest *`), never bare `npx *` or `pnpx *`.
- Set `NPM_CONFIG_CACHE=/tmp/npm-cache` if `~/.npm` is read-only; retry with `npx --offline` if offline.
