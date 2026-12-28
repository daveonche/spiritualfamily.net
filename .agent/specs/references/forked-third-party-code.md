# Forked Third-Party Code

Rules for working on forked third-party code in a consumer project. The fork's
default branch is the single source of truth; the tracked tree in the consumer
project is a synced mirror.

**Source:** Consumer project where a fork was pushed to a port branch instead
of the fork's default branch, producing repeated GitHub "Compare & pull
request" prompts, a diverged source of truth, and files deleted upstream
surviving because the tree was synced with `git archive | tar -x` in place.
**Scope:** Consumer projects that vendor or track a fork inside their own tree
(plugin directory, package directory, vendor directory). Framework-agnostic;
adapt the placeholders to the project.

## Placeholders

| Placeholder | Meaning | Example |
| :--- | :--- | :--- |
| `<plugin>` | Forked project name, also the local fork directory suffix | `acme-widget` |
| `<plugin-dir>` | Tracked directory in the consumer repository that mirrors the fork | `src/mod/acme-widget/` |
| `<default-branch>` | The fork's default branch, the only branch pushed to | `main` |
| `<manifest-doc>` | Project document recording fork URL, default branch, and full commit hash | `docs/third-party-forks.md` |

The local fork clone lives at `docs/tmp/<plugin>-fork/`. Never clone the
editable fork copy into `/tmp`: aider cannot edit gitignored files, so use
`docs/tmp/`, edit and push there, then resync into `<plugin-dir>`. Keep
`docs/tmp/` unignored in both `.gitignore` and `.agent/.aiderignore` using
`tmp/` followed by `!docs/tmp/`. Add untracked fork files directly with
`/add <path>` (never `/read-only` first); if promoting a `/read-only` file
fails with "not part of the repository", recover with `/drop <path>` then
`/add <path>`.

## Rule 1: The fork's default branch is the single source of truth

- Detect the fork's default branch:

  ```bash
  git -C docs/tmp/<plugin>-fork symbolic-ref refs/remotes/origin/HEAD --short
  ```

  or, without a local clone:

  ```bash
  git ls-remote --symref origin HEAD
  ```

- Push all fork commits directly to `<default-branch>` over SSH.
- Never push to a feature, port, or PR branch. A pushed port branch makes
  GitHub offer "Compare & pull request" and creates a second source of truth.
- Clone and push the fork over SSH only.

## Rule 2: Reconcile existing branches

If `<default-branch>` is an ancestor of a port branch, fast-forward
`<default-branch>` onto it and push:

```bash
git -C docs/tmp/<plugin>-fork checkout <default-branch> && git -C docs/tmp/<plugin>-fork merge --ff-only <port-branch> && git -C docs/tmp/<plugin>-fork push origin <default-branch>
```

If the fork's default branch is set incorrectly, change it in the fork's
repository settings rather than keeping two sources of truth.

Record the fork URL, the default branch, and the full commit hash in
`<manifest-doc>`.

## Rule 3: Sync, do not copy in place

After pushing, sync the pushed default branch into the tracked tree. Never copy
files over the existing tree without removing files deleted in the fork.

Preferred sync (`--delete` removes files deleted in the fork):

```bash
git -C docs/tmp/<plugin>-fork fetch origin --prune && git -C docs/tmp/<plugin>-fork checkout <default-branch> && git -C docs/tmp/<plugin>-fork pull --ff-only origin <default-branch> && rsync -a --delete --exclude=.git docs/tmp/<plugin>-fork/ <plugin-dir>/
```

Fallback without `rsync` (recreate the directory first so stale files are gone):

```bash
rm -rf <plugin-dir> && mkdir -p <plugin-dir> && git -C docs/tmp/<plugin>-fork archive origin/<default-branch> | tar -x -C <plugin-dir>/
```

Verify the mirror (must print nothing):

```bash
diff -rq --exclude=.git docs/tmp/<plugin>-fork <plugin-dir>
```

## Rule 4: Hard gate before any edit

Before creating or editing ANY file under `<plugin-dir>`:

1. The change must already exist as a committed and pushed commit on the fork's
   default branch.
2. Sync the tree with Rule 3 and verify with the `diff -rq` command there.
3. No in-place edits under `<plugin-dir>`.
4. No patch series applied to `<plugin-dir>`.
5. Never `git clone` or `cp -a` into `<plugin-dir>`: a nested `.git` becomes a
   gitlink and the files never enter the parent commit.
6. Clone and push over SSH only.

## Gotchas

- `git archive <commit> | tar -x -C <plugin-dir>/` without removing
  `<plugin-dir>` first leaves files that were deleted in the fork.
- Pushing to a port branch (for example `elgg7-esm-port`) leaves
  `<default-branch>` behind; GitHub then prompts "Compare & pull request" and
  the fork has two diverging sources of truth.
- A nested `.git` inside `<plugin-dir>` turns the directory into a submodule
  gitlink, so its files never appear in the parent commit.
- Keeping two branches as sources of truth causes edits to land on the branch
  that is not synced into the consumer repository.
- Unanchored `tmp/` without `!docs/tmp/` in `.gitignore` or
  `.agent/.aiderignore` makes aider skip `docs/tmp/` files on `/add`.
- Untracked files under `docs/tmp/<plugin>-fork/` cannot be promoted from
  `/read-only` to `/add` ("not part of the repository"); run fresh
  `/add <path>`, or `/drop <path>` then `/add <path>` to recover.

## Adapting this rule to a consumer project (for LLMs)

1. Replace `<plugin>`, `<plugin-dir>`, `<default-branch>`, and
   `<manifest-doc>` with the project's real paths and values.
2. Name the project's manifest document (`<manifest-doc>`) and keep the fork
   URL, default branch, and full commit hash in it.
3. Keep general fork rules (including Rule 4, `docs/tmp/` rules, and aider
   access rules) in `.agent/AGENTS.md` only; do not duplicate them into the
   consumer project's root `AGENTS.md`.
4. Put only project-specific paths, the fork manifest/registry, framework
   details, runnable commands (using `git --no-pager`), and AFM-required
   `Element reasons:` in the consumer project's root `AGENTS.md`.

## Concrete example

A consumer project tracks a forked plugin at `src/mod/acme-widget/`, clones the
fork at `docs/tmp/acme-widget-fork/`, uses default branch `main`, and records it
in `docs/third-party-forks.md`:

```bash
git -C docs/tmp/acme-widget-fork symbolic-ref refs/remotes/origin/HEAD --short
git -C docs/tmp/acme-widget-fork fetch origin --prune && git -C docs/tmp/acme-widget-fork checkout main && git -C docs/tmp/acme-widget-fork pull --ff-only origin main && rsync -a --delete --exclude=.git docs/tmp/acme-widget-fork/ src/mod/acme-widget/
diff -rq --exclude=.git docs/tmp/acme-widget-fork src/mod/acme-widget
```
