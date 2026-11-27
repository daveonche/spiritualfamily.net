# Metadata: Modern Web Guidance Conventions

## Description

Lightweight, CLI-backed spec pack for modern web platform best practices (HTML, CSS, client-side JS), distilled from `GoogleChrome/modern-web-guidance` (`v1.0.2`).

## SDLC Phase

- Phase: Design, Implementation, Review
- Applies To: All HTML, CSS, and client-side JavaScript tasks (vanilla or inside frontend frameworks)

## Complexity Rating

- Complexity: Medium
- Technical Depth: Requires familiarity with modern web platform APIs, Baseline browser compatibility, and CLI-driven guide retrieval

## Usage Guidelines

- Load `.agent/specs/modern-web-guidance/SKILL.md` on demand via the Conventions Reference Routing table in `.agent/AGENTS.md` or from `.agent/workflows/architecture/frontend-design/SKILL.md`.
- Delegates per-topic guide bodies to `npx -y modern-web-guidance@latest search|retrieve` rather than mirroring upstream's 206 guide files.

## Gotchas / Sync Notes

- Keep `references/source-listing-1.0.2.json` and the `--skill-version` flag in `rules/cli-workflow.md` aligned with the upstream `package.json` and `skills/modern-web-guidance/SKILL.md`.
- Do not duplicate `SKILL.md` content here; increment Version and Last Updated after `SKILL.md` changes.

## Version

- Current Version: 1.0.0
- Last Updated: 2026-11-27
- Stability: Active

## Validation Checklist

- [ ] `SKILL.md` carries the Convention Check Reminder line and `<!-- sentinel: specs/modern-web-guidance -->`
- [ ] `SKILL.md` declares delta-only scope, version-specific guidance handling, and general knowledge fallback
- [ ] `references/source-listing-1.0.2.json` matches the upstream version and commit
- [ ] `python3 -m pytest tests/test_s4_2_step1.py` passes
