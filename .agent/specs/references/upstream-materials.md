# Upstream Materials Reference

`tmp/upstream/` is the dedicated store for upstream source material: external
repositories cloned or copied there (for example,
`tmp/upstream/elgg-llm-skills`) to provide concrete knowledge for
orchestrator-guided work. It is never checked into git.

## Rules

- **General purpose:** Ground any task that needs concrete knowledge (spec pack
  distillation, code review, migration or upgrade guidance, framework
  questions), not only spec pack work. This applies in any project using
  `.agent/`.
- **Temporary but recoverable:** Contents live under `tmp/` and may be cleaned
  up when no longer needed by explicit user decision, never by the
  orchestrator. If required material is missing, ask the user to clone or copy
  it back into `tmp/upstream/<name>/`; never substitute memory or invention.
- **Read-only:** Never edit, modify, or delete anything under `tmp/upstream/`.
  Cite or distill its concrete knowledge into task output; when a distillation
  feeds a spec pack, record the upstream version covered.
- **Loading:** Never `/add` a file under `tmp/upstream/` for editing; request
  upstream files with `/read-only` only.
- **Untracked and gitignored:** Never commit or force-add (`git add -f`)
  anything under `tmp/upstream/`. If `git --no-pager status --porcelain` ever
  lists paths under `tmp/upstream/`, stop and fix the ignore rule first. If
  `git --no-pager check-ignore -v tmp/upstream/<probe>` reports no rule, add
  `tmp/upstream/` to `.gitignore` before storing material there.
