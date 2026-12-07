# Mobile App Design & Implementation Rules

CRITICAL Rules:

1. Run Project Framework Detection before any design or coding guidance; never assume the mobile framework or UI stack.
2. Detection is read-only: it never modifies or generates project files.
3. The mobile framework choice is made in Phase 3 (tech stack); this skill adapts to it and never re-litigates it. If no mobile client is in the tech stack, stop.
4. Complete all planning in /ask mode before implementation; generate all files in code mode only.
5. Never skip [STOP] points; loop for feedback until explicit 'proceed' is received at each step.
6. Output requirements (entry points, project layout, platform config) come from the detected framework spec and the tech stack document, never from hard-coded assumptions.
7. Always include the branding signature built from the confirmed [BRAND_NAME] and [BRAND_URL]; never hard-code a brand.
8. Plan offline behavior from the start; never treat connectivity as guaranteed.
9. Respect platform design languages on every targeted platform.
10. Load referenced specs per the routing table before creating or editing matching files; never "just in case".
11. Keep documentation precise and actionable; generated markdown follows GFM.
12. Persist the approved mobile design artifact in [STEP 3A] before implementation; downstream phases load it from the file, never from transcript recall.
13. Never submit to an app store from this skill; store publishing flows through `$deployment-release`.

## Sources

Distilled from [FerroxLabs/wayland `build-mobile-app/SKILL.md`](https://github.com/FerroxLabs/wayland/blob/main/src/process/resources/skills-library/bodies/workflows/build-mobile-app/SKILL.md) (its framework decision gate, offline-first emphasis, platform design-language and accessibility gotchas, and store-listing step; its requirements/system-design/API/build/test steps map to existing chain phases and are not duplicated here). Always adapt platform targets and store strategy to the project's actual stack.
