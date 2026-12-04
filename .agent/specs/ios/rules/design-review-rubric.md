# iOS Design Review Rubric

Distilled from upstream `gstack` (`ios-design-review`). Use this rubric
when auditing iOS screens for visual polish, layout, and accessibility.
Score each screen from 0 to 10 on every dimension and flag any score
below 7 with a concrete fix and tradeoff.

## Dimensions

1. **Typography hierarchy:** Match Apple HIG display, body, and caption
   scales with SF Pro and Dynamic Type. Avoid 12pt body text.
2. **Spacing rhythm:** Follow a 4pt or 8pt grid and respect safe area
   insets. Avoid arbitrary paddings such as 17pt, 23pt, or 31pt.
3. **Color hierarchy:** Give primary actions the highest contrast, mute
   secondary actions, and keep destructive actions distinct. Verify Dark
   Mode and WCAG AA contrast (4.5:1 for body text, 3:1 for large text).
4. **Touch targets:** Keep every interactive element at least 44x44pt
   and tappable text at least 24pt.
5. **Loading, empty, and error states:** Provide intentional states for
   async work and explain next actions in empty states.
6. **Accessibility:** Add VoiceOver labels on every interactive element,
   verify layouts at Dynamic Type XXL, respect Reduce Motion, and test
   color blindness contrast (deuteranopia).
7. **Animation discipline:** Limit simultaneous animations to 2, keep UI
   feedback between 200ms and 300ms, and tune spring damping for context.
8. **iOS idiom alignment:** Prefer native `NavigationStack`, `List`,
   `Form`, and system sheets over web style hamburger menus.
9. **Information density:** Avoid horizontal scroll on standard screens,
   anchor long screens, and use native list actions.
10. **AI slop check:** Remove placeholder text, generic stock layouts,
    and Android Material Design patterns.
