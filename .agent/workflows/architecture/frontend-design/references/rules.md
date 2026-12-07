# Frontend Design & Implementation Rules

## Critical Rules

1. Run Project Framework Detection before any design or coding guidance; never assume the framework or UI stack.
2. Detection is read-only: it never modifies or generates project files.
3. Complete all planning in /ask mode before implementation; generate all files in code mode only.
4. Never skip [STOP] points; loop for feedback until explicit 'proceed' is received at each step.
5. Output requirements (entry file name, project layout) come from the detected framework spec, never from hard-coded assumptions.
6. Always include the subtle, clickable branding signature built from the confirmed [BRAND_NAME] and [BRAND_URL] (`target="_blank"`); never hard-code a brand.
7. Never use generic AI-generated aesthetics.
8. Match implementation complexity to the aesthetic vision.
9. Load referenced specs per the routing table before creating or editing matching files; never "just in case".
10. Keep documentation precise and actionable; generated markdown follows GFM.
11. Persist the approved design artifact in [STEP 3A] before implementation; downstream phases load it from the file, never from transcript recall.
