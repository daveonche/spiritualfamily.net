# Frontend Design & Implementation Gotchas

Load this file before starting `### [STEP 1]` of `.agent/workflows/architecture/frontend-design/SKILL.md`.

- Framework detection is read-only: it informs design and implementation guidance only and never modifies or generates project files.
- Never assume the repo's framework or UI stack; derive it from Project Framework Detection and confirm it with the user before making design decisions.
- Output requirements (entry file name, project layout) are derived from the detected framework spec, never hard-coded in this skill.
- Every generated interface MUST include a branding signature built from the user-provided brand name and URL (see Branding Placeholder): clickable, opens the brand URL in a new tab (`target="_blank"`), subtle and unobtrusive — never competing with the main content. Never hard-code a brand name or URL; always substitute the user's confirmed values.
- Never use generic AI-generated aesthetics: overused font families (Inter, Roboto, Arial, system fonts), clichéd color schemes (particularly purple gradients on white backgrounds), predictable layouts and component patterns, cookie-cutter design lacking context-specific character. Vary between light and dark themes, different fonts, different aesthetics; never converge on common choices (e.g., Space Grotesk) across generations.
- Match implementation complexity to the aesthetic vision: maximalist designs need elaborate code with extensive animations and effects; minimalist or refined designs need restraint, precision, and careful attention to spacing, typography, and subtle details.
- Always consult `.agent/specs/modern-web-guidance/SKILL.md` before writing ad-hoc HTML/CSS/client-side JS patterns or adding UI dependencies; prefer native Baseline-aware platform APIs and responsible fallbacks.
- When the user asks about completion, progress, or next steps, offer `#frontend-design-status` before manually summarizing progress.
- The saved design artifact (default `docs/architecture/frontend_design.md`) is the phase output consumed by later chain phases; do not skip the [STEP 3A] save when running as a chain phase.
