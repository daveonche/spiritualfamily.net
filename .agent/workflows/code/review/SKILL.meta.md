# Metadata: Code Review Prompt

## Description

Provides a staged workflow for reviewing a project repository (or a narrower path the user gives), collecting optional coding conventions, running a security pass on files that touch sensitive areas, and implementing approved improvements after a controlled `/code proceed` transition. It runs at sprint close in both chains and on demand after any implementation step.

## AI Assistant Compatibility

- Tested With:
  - Aider
  - LLM: GLM 5.3 Flash
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)

## SDLC Phase

- Phase: Development
- Sub-Phase: Code Review
- Workflow: Review, Confirm, Improve

## Complexity Rating

- Complexity: Medium
- Cognitive Load: Moderate
- Technical Depth: Requires code analysis and convention awareness

## Usage Guidelines

- Prerequisite: A project repository exists to review
- Requires:
  - Optional path via `$code-review [path]` (no path means the whole repository)
  - Optional coding convention or convention file
  - `/ask` mode before review
  - `/code proceed` before implementation

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes
- Requires Contextual Awareness: High
- Mode Sensitive: Yes (`/ask` for review, `/code` for implementation)
- Command Driven: Yes (`$code-review [path]`, `/ask`, `/code proceed`)
- Sequential Execution: Enforced stage order

## Best Practices

- Ask for coding conventions before reviewing
- Keep the review concise and focused
- Wait for user confirmation before implementation
- Require explicit `/code proceed` before editing
- Review against agreed conventions and general best practices
- Audit the test directory against the three part testability boundary to flag unneeded documentation tests

## Potential Challenges

- Missing or vague coding conventions
- Reviewing a large repository without a clear risk ranking
- User confusion around mode switching
- Implementing changes before confirmation
- Scope creep beyond confirmed improvements

## Recommended Mitigation Strategies

- Explicit convention prompt at the start
- Keep review within the user-set path, or rank files by risk for a whole-repository scope
- Use clear `[STOP]` points
- Use a short, unambiguous `/code proceed` handoff
- Confirm exact improvements before coding

## Security Pass Sync Notes

- The security checklist lives at `references/security.md` and loads only in STEP 3A, for files that touch auth, input handling, file access, secrets, dependencies, or configuration.
- Security findings follow the same numbered-option and `/code proceed` gate as other findings; no fix is applied outside it.
- The security checklist's reproducer-test and "after reporting" sections describe local branch audits. Treat them as optional guidance inside STEP 5 validation, not as a separate fix path.
- Pentest is a separate workflow (`$code-pentest`) that runs against deployed targets; it is not part of this review's STEP 3A.
- The sentinel lines `<!-- sentinel: code/review -->` (SKILL.md) and `<!-- sentinel: code/review/security -->` (references/security.md) must remain the final content lines of their files.

## Gotchas / Sync Notes

- Inline gotchas and CRITICAL rules moved to `references/gotchas.md` and `references/rules.md` (loaded on demand); SKILL.md keeps pointer sections.

## Version

- Current Version: 1.3.2
- Last Updated: 2026-12-06
- Stability: Experimental

## Integration Points

- `.agent/AGENTS.md` shorthand orchestrator
- `.agent/workflows/code/review/SKILL.md`
- `.agent/workflows/code/review/references/blocker-gate.md` (blocker gate, STEP 3)
- `.agent/workflows/code/review/references/checklist.md` (structured checklist, STEP 3)
- `.agent/workflows/code/review/references/security.md` (security pass, STEP 3A)
- `.agent/workflows/code/implementation/SKILL.md`
- `.agent/workflows/testing/unit-test/SKILL.md`
- `.agent/workflows/code/pentest/SKILL.md` (separate; runs against deployed targets at the post-review phase)

## Success Metrics

- All workflow stages completed
- User conventions collected before review
- User confirmation before edits
- Successful `/code proceed` transition
- Confirmed improvements implemented

## Failure Modes

- Review started outside `/ask` mode
- Missing repository or unreadable scope
- Unclear or skipped conventions
- Changes attempted before `/code proceed`
- Review scope expands beyond the path the user set
- Security pass findings applied without the review's `/code proceed` gate
