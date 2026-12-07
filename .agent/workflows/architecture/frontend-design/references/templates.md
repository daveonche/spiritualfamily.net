# Frontend Design & Implementation Templates

Resolve every bracketed placeholder from context before outputting any
template.

## Context Verification

```text
I have found in the context (per quote scan):
✓/✗ Framework detection procedure in .agent/workflows/documentation/framework-docs/references/framework-detection.md
✓/✗ Framework spec in [filename]
✓/✗ Loaded references in [filenames]
```

## Design Direction

```text
Design Direction:

1. Purpose: [what problem this interface solves; who uses it]
2. Tone: [one committed extreme — brutally minimal, maximalist chaos, retro-futuristic, organic/natural, luxury/refined, playful/toy-like, editorial/magazine, brutalist/raw, art deco/geometric, soft/pastel, industrial/utilitarian — or a direction truer to the context]
3. Differentiation: [the one thing someone will remember]
4. Typography: [distinctive display font paired with a refined body font; never generic choices]
5. Color & Theme: [cohesive aesthetic via CSS variables; dominant colors with sharp accents over timid, evenly-distributed palettes; light or dark]
6. Motion: [high-impact moments: one well-orchestrated page load with staggered reveals (animation-delay), scroll-triggered and hover surprises; CSS-only for HTML, Motion library for React when available]
7. Spatial Composition: [unexpected layouts, asymmetry, overlap, diagonal flow, grid-breaking elements, generous negative space or controlled density]
8. Backgrounds & Visual Details: [atmosphere and depth: gradient meshes, noise textures, geometric patterns, layered transparencies, dramatic shadows, decorative borders, custom cursors, grain overlays]
9. Branding Integration: [one pattern for the [BRAND_NAME] signature from the Branding Patterns section below, linking to [BRAND_URL]]
10. Framework Alignment: [how the direction conforms to the detected framework spec and each loaded reference]
```

## Design Plan

```text
Design Plan:

1. File Inventory:
   - [entry file named per the detected framework spec]
   - [styles, scripts, and components per the detected framework — e.g., React components when the framework spec calls for them]
   - [any generated *.md documentation, which must follow .agent/specs/references/github-flavored-markdown.md]
2. Structure: [page/component hierarchy, layout regions, responsive behavior]
3. Design Tokens: [CSS variables for palette, type scale, spacing, shadows]
4. Motion Plan: [page-load choreography, scroll and hover states, reduced-motion fallback]
5. Branding Element: [the chosen signature pattern, its placement, and how it stays subtle: small size, muted colors or reduced opacity, never a focal point; uses the confirmed [BRAND_NAME] and [BRAND_URL]]
6. Framework Conformance: [how each file follows the detected framework spec and each loaded reference]
```
