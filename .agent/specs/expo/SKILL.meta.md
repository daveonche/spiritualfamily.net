# Expo Conventions Metadata

## Purpose

Metadata companion for `.agent/specs/expo/SKILL.md`, a delta-conventions spec pack distilled from the open-source framework skills in `https://github.com/expo/skills`.

## SDLC Phase

Design, Implementation, Migration, and Maintenance (Expo / React Native mobile applications).

## Complexity Rating

Medium — 16 atomic rule files under `rules/` covering project setup, routing, UI, animation, data fetching, native modules, brownfield integration, and SDK upgrades.

## Usage Guidelines

- Load `.agent/specs/expo/SKILL.md` via `/read-only` when Project Framework Detection identifies Expo.
- Load individual `.agent/specs/expo/rules/<topic>.md` files on demand rather than all at once.
- Keep paid EAS service skills (`eas-*`) and experimental skills (`expo-mascot`, `expo-migrate-module`) out of this pack unless scope is explicitly expanded.

## Gotchas and Sync Notes

- Upstream source is tracked in `.agent/specs/expo/references/source-listing-759923e0f3.json`.
- When refreshing from `expo/skills`, update affected `rules/` files and replace the provenance manifest in the same change.
- Keep `SKILL.md` and `SKILL.meta.md` compliant with `tests/test_s4_2_step1.py` and `.agent/specs/references/github-flavored-markdown.md`.

## Version

- **Current Version:** 1.0.2
- **Last Updated:** 2026-12-29
- **Stability:** Stable

## AI Assistant Compatibility

- LLM: Gemini Helium
- Tested With: Aider

## Validation Checklist

- [ ] `SKILL.md` follows the section order in `.agent/specs/references/spec-pack-standard.md`
- [ ] `SKILL.md` includes `Convention Check Reminder`, `**Scope:**` exclusions, version-specific guidance, general-knowledge fallback, and `<!-- sentinel: specs/expo -->`
- [ ] All 16 rule files in `rules/` are indexed in `SKILL.md`
- [ ] Provenance manifest exists under `references/`
- [ ] `python3 -m pytest tests/test_s4_2_step1.py` passes
