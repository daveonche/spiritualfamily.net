# Agent-Flavored Markdown (AFM) Convention

Conventions for creating and reviewing `AGENTS.md` files: the agent-facing
documentation that tells coding agents how to work in this repository.
Derived from the AGENTS.md standard at [AGENTS.md](https://agents.md/), with structure
and metadata guidance adapted from the Agent-Flavored Markdown
specification at
[AFGM Specification](https://wso2.github.io/agent-flavored-markdown/specification/).

Use this file as the review criteria when creating or reviewing an
`AGENTS.md` file.

Note the distinction: `AGENTS.md` gives a coding agent context about this
repository; a WSO2 AFM `.afm.md` file defines a deployable AI agent (role,
model, tools, interfaces). This convention covers `AGENTS.md` only.

## Placement and precedence

- Put the main project file at the repository root: `AGENTS.md`.
- In monorepos, put nested `AGENTS.md` files in each package or subproject.
- The closest `AGENTS.md` to the file being edited takes precedence.
- An explicit user chat prompt always overrides any `AGENTS.md` content.

## Recommended sections

Create or update `AGENTS.md` with the sections that apply:

- Project overview
- Setup commands
- Build and test commands
- Code style guidelines
- Testing instructions
- Commit and PR instructions
- Security considerations
- Deployment steps
- Large datasets or reproducibility notes

## Structure conventions

Adapted from the AFM specification; recommended, not required by the
AGENTS.md standard:

- Optionally start with a YAML front matter block (`---` delimited) for
  minimal metadata: `name`, `description`, `version`. The body is what
  agents read; keep front matter to a few fields.
- Open the body with a role-style section describing the agent's purpose
  and responsibilities in this repository (the AFM `# Role` pattern),
  followed by an instructions-style section with the directives that
  govern behavior (the AFM `# Instructions` pattern). The remaining
  recommended sections follow.
- Apply progressive disclosure: keep the root file concise and move detail
  into referenced files (e.g., `docs/`, conventions references) rather
  than growing it unbounded.

## Content rules

- Use standard Markdown. No required fields or headings.
- Keep the file concise and agent-focused.
- Prefer exact shell commands over prose descriptions.
- If tests are listed, agents should run them and fix failures before
  finishing.
- Add or update tests for code that changes.
- Markdown syntax itself follows the repository GFM rules in
  `references/github-flavored-markdown.md`.

## Reference skeleton

```markdown
# AGENTS.md

## Setup commands
- Install deps: <command>
- Start dev server: <command>
- Run tests: <command>

## Code style
- <style rule>
- <style rule>

## Testing instructions
- <test workflow>

## PR instructions
- Title format: <format>
```

## Review checklist

When reviewing an `AGENTS.md` file, verify:

- [ ] Located at the repository root (or nested per package in monorepos).
- [ ] Concise and agent-focused; no human-marketing prose.
- [ ] Commands are exact and runnable, not prose descriptions.
- [ ] Sections present where applicable (setup, build/test, style,
      testing, PR, security).
- [ ] Role/instructions-style opening context, per Structure conventions.
- [ ] Follows the GFM rules in
      `references/github-flavored-markdown.md`.
- [ ] Detail lives in referenced files, not duplicated inline.
- [ ] Streamlined format kept: substance verbatim, no flag-by-flag tutorials (Streamlined Format hard rule).

## Gotchas

- The closest `AGENTS.md` wins: a nested file silently overrides the root
  file for paths in its subtree.
- An explicit user chat prompt overrides any `AGENTS.md` content; do not
  write instructions that assume they cannot be overridden.
- `AGENTS.md` is not the WSO2 AFM format: do not add `interfaces`,
  `tools`, or `model` front matter intended for `.afm.md` agent
  definitions.

## Validation

Before committing `AGENTS.md` changes: render-check against the GFM rules,
run every listed command once to confirm it works, and re-check the review
checklist above.

## Streamlined Format (hard rule)

When creating or updating any `AGENTS.md` covered by this convention, keep
the streamlined format: preserve every command, flag, prerequisite, and
authoring rule verbatim; strip redundant prose and flag-by-flag tutorials,
never substance. Detailed rationale lives in referenced files (progressive
disclosure above), not duplicated in the root file.

For consumer projects using `.agent/`, keep general rules (such as fork
workflows, `docs/tmp/` scratch rules, `.agent/` overwrite warnings, SSH auth,
and generic dash/log rationale) in `.agent/AGENTS.md` only. The consumer
project's root `AGENTS.md` should carry only project-specific paths,
registries, runnable commands (using `git --no-pager`), and the AFM-required
`Element reasons:` for the bounded test command.

## Bounded Test-Command Format (hard rule)

When generating or revising the test-suite command documented in a project's
repo-root `AGENTS.md`, emit the bounded, log-forwarded format with the OK
conditional rather than a bare runner invocation. The format is tool-agnostic:
it wraps whatever test
runner the target repository documents, and no worked example may name a
tool that repository does not use. The wrapper instance maintained in
rule 1 is the pattern for consumer projects using docker and docker
compose — they receive the `.agent/` folder install for orchestration and
run their dev stack under the merged Compose definition. This orchestrator
repo itself runs aider in docker and uses no wrapper.

1. Required shape — one line:
   `mkdir -p .log && bash -o pipefail -c "<runner invocation> --<first-failure flag> 2>&1 | tail -n 50" > .log/<name>.log 2>&1 && { echo OK; tail -n 1 .log/<name>.log; } || { echo FAILED; tail -n 20 .log/<name>.log; }`,
   where `<runner invocation>` is the test-suite command exactly as the
   target repo-root `AGENTS.md` documents it, `<first-failure flag>` is
   that runner's own stop-early option, and `<name>` is the log file name
   (e.g. the runner's name).
   The consumer-project wrapper instance, maintained as the worked example
   for repos using docker and docker compose — the docker compose exec
   wrapper is baked into the `.agent/` install and stays fixed; the runner
   invocation and first-failure flag inside it are supplied per rule 3:
   `mkdir -p .log && bash -o pipefail -c "docker compose -f compose.yml -f compose.dev.yml exec -T app <runner invocation> --<first-failure flag> 2>&1 | tail -n 50" > .log/<name>.log 2>&1 && { echo OK; tail -n 1 .log/<name>.log; } || { echo FAILED; tail -n 20 .log/<name>.log; }`.

2. All elements are mandatory, and the generated repo-root `AGENTS.md`
   must carry each one-line reason:
   - `mkdir -p .log &&` — creates the gitignored log directory first so
     the redirect cannot fail on a missing directory.
   - `bash -o pipefail -c` — the command runner may be dash; the wrapper
     guarantees bash, and pipefail preserves the test suite's exit code
     through the tail so the OK conditional sees the real result.
   - first-failure flag — the runner's own stop-early option
     (PHPUnit: `--stop-on-failure`); halts at the first failing test
     instead of dumping every failure of a large suite. Never guess the
     flag: take it from the runner's documentation or installed source.
   - `2>&1` — merges stderr (dependency-manager noise prints there) into
     the same stream.
   - `| tail -n 50` — bounds what the log holds while always retaining the
     tail, where the result block prints (e.g. PHPUnit's "OK (N tests, M
     assertions)" or the failure summary).
   - `> .log/<name>.log 2>&1` — forwards the bounded output into the
     gitignored log so the chat channel never receives the suite's
     progress lines.
   - `&& { echo OK; tail -n 1 .log/<name>.log; }` — OK prints only when
     every test passed; the log's last line is the runner's summary, so it
     prints as the evidence line for records.
   - `|| { echo FAILED; tail -n 20 .log/<name>.log; }` — on any failure,
     prints FAILED plus the failure block tail from the log.

3. Grounding before writing: quote the test command currently documented in
   the target repo-root `AGENTS.md` and translate the format onto that
   exact runner and invocation context. Never emit the format over an
   assumed runner, and never transplant a worked example from another
   repository: the only runner named in the generated command is the one
   the target repository's own documentation quotes.

4. Boundary: the OK conditional and the `.log/` forward are part of this
   format, not separate capture variants — the inner `tail -n 50` bounds
   what the log holds, the redirect keeps the chat channel to the status
   lines, and the failure tail reads the log. Do not strip them back to a
   bare bounded invocation: a command that lets suite progress lines into
   the chat channel defeats the bounding.
