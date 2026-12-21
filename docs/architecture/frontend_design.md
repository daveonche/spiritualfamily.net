# Frontend Design: Spiritual Family Online Theme

Design artifact for the Spiritual Family Network theme plugin (`spiritual_family_theme`) on Elgg 7.1.4 with PHP 8.5.13. This artifact records the approved design direction and the approved design plan that later phases load from file.

## Design Direction

### 1. Purpose

A community home for the Spiritual Family Network where members share posts, photos, videos, and support campaigns. The front page is the community's living room: a hero, featured blogs, latest pages, upcoming events, a newsletter subscription box, and teasers into the three extension groups (campaigns, galleries, videos). The theme must make all of these feel like one coherent family space, give thewire a warm, inviting composer with photo and video sharing buttons below the input box, and modernize the navigation tabs, the widget panels, and the sidebar so the whole shell feels current on phones, tablets, and desktops.

### 2. Tone

Celestial editorial: a warm, luminous night-sky aesthetic that feels sacred without being churchy; refined serif display type over deep indigo with candlelight amber accents.

### 3. Differentiation

Constellation threads: thin luminous lines that connect cards, avatars, tabs, and section markers, making the community's connections visible. The front page reads as one continuous constellation from hero to newsletter, and the sidebar's widget stack is threaded the same way.

### 4. Typography

- Display: Fraunces (variable serif, optical sizing, soft/wonky axes) for headings and the brand.
- Body: Karla for UI and prose.
- Mono: IBM Plex Mono for metadata, timestamps, event dates, and tab counters.
- Loading: self-hosted WOFF2, `font-display: swap`, preload only the two faces used above the fold (Fraunces display and Karla regular), and `font-size-adjust: from-font` on the body so the fallback stack keeps the same visual size while the web fonts load.
- Fallback stacks: `"Fraunces", "Iowan Old Style", "Palatino Linotype", Georgia, serif`; `"Karla", "Segoe UI", system-ui, sans-serif`; `"IBM Plex Mono", ui-monospace, "SFMono-Regular", Menlo, monospace`.
- Sizing: `rem` for font sizes, unitless `line-height` (1.5 body, 1.15 display), `clamp()` for display sizes with the maximum no more than 2.5 times the minimum, and `max-inline-size: 60ch` on prose blocks.
- Wrapping: `text-wrap: balance` on headings, `text-wrap: pretty` on body prose, `overflow-wrap: break-word` on user-generated content.

### 5. Color & Theme

Dark theme. Deep indigo (`#0E1230` / `#141A3D`) base, warm parchment (`#F5EDE0`) text, candlelight amber (`#F2A93B`) primary accent, soft rose (`#E58A8A`) secondary, sage (`#8FB89A`) tertiary for success. CSS variables for all, including a raised surface token for widgets and a translucent token for the sticky sidebar.

Contrast rules:

- Amber is an accent, never body text on parchment. The newsletter card and any parchment surface use indigo (`#0E1230`) for text and a darkened amber (`#8A5A12`) for links and borders, which clears 4.5:1.
- Amber on indigo clears 4.5:1 for text and 3:1 for borders and icons; the hairline borders at 20% opacity are decorative only and never the sole indicator of a control boundary.
- State is never carried by color alone: the active tab pairs its amber glow with a constellation dot and `aria-current`, and success and error messages pair sage or rose with an icon and text.
- `color-scheme: dark` is declared on `:root` so form controls and scrollbars match.
- `@media (forced-colors: active)` gives the tab underline, card borders, and the constellation dot system colors (`CanvasText`, `LinkText`, `Highlight`) so they survive High Contrast mode.
- Tints are generated with `color-mix(in oklab, var(--token), white 12%)`, never by adjusting the lightness channel in `oklch`.

### 6. Motion

Page load with staggered star-like reveals (opacity + translateY, animation-delay); hover on cards lifts with a soft amber glow; thewire composer focus draws a constellation line; tab switches slide an amber underline between labels; widget panels fade in as they enter the viewport; scroll-triggered fade-ins for gallery grids and the events timeline.

Implementation rules:

- Only `opacity` and `transform` (including the individual `translate` and `scale` properties) are animated, so the work stays on the compositor.
- Entry reveals use `IntersectionObserver` adding a class, not a scroll listener; the observer disconnects after the first reveal.
- Scroll-bound effects that are purely decorative may use `animation-timeline: scroll()` behind `@supports (animation-timeline: scroll())`, with the static state as the default.
- Reduced motion: every animation is declared inside `@media (prefers-reduced-motion: no-preference)` so the static state is the default and no `animation: none` override is needed. Non-motion transitions (color, background-color) stay enabled.
- No auto-running animation lasts more than five seconds without a visible pause control; nothing flashes more than three times per second.
- Elements that animate in must end in their final visible state, so content is never left at `opacity: 0`.
- The tab underline transition is wrapped in `@media (prefers-reduced-motion: no-preference)`; without it the underline jumps directly to the new tab.

### 7. Spatial Composition

Asymmetric editorial grid. Front page flow: hero with offset serif headline and constellation diagram, then featured blogs as an editorial three-card row joined by an amber thread, then latest pages as a compact two-column list with page-fold icons, then upcoming events as a horizontal timeline strip with mono dates, then the newsletter box as a parchment card with a wax-seal button, then campaign, gallery, and video teasers in a staggered grid. Campaign cards overlap slightly with a thread connecting them.

Gallery grid: native masonry (grid lanes) is not Baseline, so the default is a CSS grid with `grid-auto-flow: dense` and `repeat(auto-fill, minmax(240px, 1fr))` tracks, which packs varied heights without a script. Native masonry is layered on behind `@supports (grid-template-rows: masonry)` so browsers that ship it get true packing and everyone else keeps the dense grid. `grid-auto-flow: dense` is never applied to a container whose children carry a meaningful reading order; gallery tiles are links, so the visual reorder is acceptable there and nowhere else.

Tabs: a single pill-and-underline tab bar (owner profile, group, and settings tabs) with mono counters, horizontally scrollable with edge fade on narrow screens, wrapping to a two-row grid on wide screens; the active tab carries an amber glow and a constellation dot.

Tab underline mechanism: the underline is a `::before` pseudo-element on the tab list, tethered to the active item with `anchor-name: --active` on the active tab and `position-anchor: --active` plus `anchor(self-start)`/`anchor(self-end)` insets on the pseudo-element. Anchor positioning is not Baseline (no Firefox support), so `@supports not (position-anchor: --active)` hides the pseudo-element and draws a static `border-block-end` on the active tab instead. The visual state is always paired with `aria-current="page"` (or `aria-selected` for in-page tabs) so assistive technology gets the state without the underline. The underline transition sits inside `@media (prefers-reduced-motion: no-preference)`.

Widgets: each widget becomes a panel card with a corner ornament, a small mono eyebrow label, and a hairline amber border; widget headers get a subtle icon; widget content inherits the parchment-on-indigo contrast; drag handles and the widget menu restyle to match.

Sidebar: a sticky, translucent glass column on desktop (>= 1024px) that scrolls independently of the main column; on tablets (768-1023px) it collapses to a two-column widget grid below the main content; on phones (< 768px) it becomes a single-column stack with collapsible widget panels (native `<details>` or a disclosure button) so the page stays short. The sidebar never overlaps content, never traps scroll, and keeps a 44px minimum touch target on every control.

Sidebar mechanism: the responsive switch is driven by container queries on the layout wrapper (`container: layout / inline-size`), not viewport media queries, so the same sidebar works inside a narrower column. The sticky column uses `position: sticky`, `max-block-size: 100dvh`, `overflow-y: auto`, `scrollbar-gutter: stable`, and `overscroll-behavior: contain` so it scrolls on its own without chaining into the page. The glass effect is `backdrop-filter: blur(12px)` over a translucent surface token, with `@supports not (backdrop-filter: blur(1px))` falling back to the opaque raised-surface token so text contrast never depends on what sits behind it. Clipping uses `overflow: clip` rather than `hidden` where no scrolling is wanted. The phone collapse uses native `<details>`/`<summary>`, so no script is required and keyboard behavior comes from the platform.

### 8. Backgrounds & Visual Details

Subtle sacred geometry line patterns (SVG, low opacity), grain overlay, radial gradient glow behind the hero, thin 1px borders in amber at 20% opacity, decorative corner ornaments on cards and widget panels, a faint starfield behind the events timeline, and a soft backdrop blur on the sticky sidebar.

### 9. Branding Integration

Contextual Integration: a small "Spiritual Family Online" signature in the footer ornament with a constellation dot, linking to <https://spiritualfamily.online/> in a new tab (`target="_blank"`); subtle, muted amber. The same mark appears once, small, at the foot of the sidebar on desktop.

### 10. Framework Alignment

Elgg 7.1.4 plugin skeleton with an `elgg-plugin.php` manifest, `views/default/` overrides only (no core edits), CSS via a theme CSS view registered through view extensions, ESM for any JS per modern-web-guidance, PHP 8.5 strict types per php-best-practices, GFM for the design artifact. Front page sections read from the confirmed plugins: `coldtrick/blog_tools` v18.0, core pages, `coldtrick/event_manager` v22.0.1, `coldtrick/newsletter` v13.1.2. Tabs and widgets override Elgg's existing navigation and widget views rather than replacing the widget system; the sidebar layout uses CSS grid with container queries and native disclosure for the mobile collapse, no JS required for the responsive behavior.

### 11. Browser Support Policy

Default target: Baseline Widely available. A feature that is not Baseline Widely available ships behind `@supports` with a working static fallback, never as the only path. No JavaScript polyfill is loaded for any of these; every fallback is CSS-only so the page renders without script.

| Feature | Support note | Fallback |
| :--- | :--- | :--- |
| Anchor positioning (tab underline) | Not Baseline; no Firefox support | `@supports not (position-anchor: --active)` draws a static `border-block-end` on the active tab |
| Native masonry (`grid-template-rows: masonry`) | Not Baseline; Safari only | Dense CSS grid with `grid-auto-flow: dense` |
| `backdrop-filter` (glass sidebar) | Widely available | `@supports not (backdrop-filter: blur(1px))` uses the opaque raised-surface token |
| `animation-timeline: scroll()` | Not universally available | Static state; the effect is decorative only |
| Container queries | Widely available | Viewport media queries as the outer fallback |

### 12. Asset Inventory

Every image asset the theme needs, with format, dimensions, and where it is used. Assets live in `src/mod/spiritual_family_theme/graphics/` and are served through `elgg_get_simplecache_url()` for CSS-referenced files and `elgg_normalize_url()` for head-referenced files.

| Asset | Format | Dimensions | Used in |
| :--- | :--- | :--- | :--- |
| Brand logo | SVG, with a 512×512 PNG fallback | Vector, 40px tall in the header | `page/elements/header.php` brand mark; `og:image` fallback |
| Hero image | AVIF with a WebP fallback | 1600×900, 16:9 | Front page hero, behind the offset serif headline; `fetchpriority="high"` |
| Favicon | SVG `rel="icon"` plus a 32×32 PNG and a 180×180 `apple-touch-icon` | 32×32, 180×180 | `page/elements/head.php` override |
| Social share image | PNG | 1200×630 | `og:image` and `twitter:image` in the head override |

Rules: every `<img>` carries explicit `width` and `height`; the hero image is the only `fetchpriority="high"` resource on the front page; decorative SVG patterns are inlined in CSS, not fetched; no asset is loaded from a third-party origin.

## Design Plan

### 1. File Inventory

Theme plugin root: `src/mod/spiritual_family_theme/`.

Skeleton (S1.16 step 3):

- `elgg-plugin.php` — manifest: id `spiritual_family_theme`, name "Spiritual Family Theme", version `0.1.0`, requires `elgg/elgg: ^7.1`, bootstrap class, view extensions for the theme CSS and ESM
- `composer.json` — plugin metadata (name, type `elgg-plugin`, version)
- `classes/SpiritualFamily/Theme/Bootstrap.php` — activation entry point: registers the theme CSS and ESM, the marker view extension, and the front page route (added in step 5)
- `views/default/spiritual_family_theme/theme.css` — design tokens and base styles
- `views/default/spiritual_family_theme/theme.mjs` — ESM entry point: IntersectionObserver reveal animations, reduced-motion guard
- `views/default/spiritual_family_theme/marker.php` — minimal visible marker: constellation dot plus the "Spiritual Family Online" signature
- `views/default/{page/elements,page/layouts,navigation,object,resources}/.gitkeep` — override directory structure ready to receive theme overrides; the `widgets/` directory arrives with S1.19

Front page (S1.16 step 5):

- `views/default/resources/index.php` — theme-controlled front page (exact path confirmed against the installed `custom_index` plugin during implementation)
- `views/default/spiritual_family_theme/front/` — `hero.php`, `featured_blogs.php`, `latest_pages.php`, `upcoming_events.php`, `newsletter.php`, `teasers.php`

Shell: tabs, widgets, sidebar (S1.19; not delivered by S1.16, whose scope was the skeleton):

- `views/default/navigation/tabs.php` — pill-and-underline tab bar override
- `views/default/page/elements/sidebar.php` — sticky glass sidebar override
- `views/default/page/layouts/one_sidebar.php`, `two_sidebar.php` — responsive grid layout overrides
- `views/default/page/elements/header.php`, `footer.php` — header (brand mark, nav) and footer (branding signature) overrides
- `views/default/page/elements/widget.php` — widget panel card wrapper override (exact path confirmed during implementation)
- `views/default/spiritual_family_theme/widgets/panel.php` — shared widget panel wrapper

Extension interfaces (S1.16 step 8, delivered as a `view` event wrapper rather than copied views):

- `classes/SpiritualFamily/Theme/ViewWrapper.php` — maps `object/campaign` → `sft-campaign-card`, `object/album` → `sft-gallery-card`, `object/videos` → `sft-video-card`; registered under `events` in `elgg-plugin.php`
- `views/default/object/campaign.php`, `views/default/object/album.php`, `views/default/object/videos.php` — the plugin views the wrapper targets (read-only; never copied into the theme)
- `views/default/thewire/` — thewire composer override with photo and video share buttons below the input box (S1.19; exact paths confirmed against core `thewire` during implementation)

Head and assets (S1.19):

- `views/default/page/elements/head.php` — favicon links and `og:image`/`twitter:image` meta
- `graphics/` — logo, hero image, favicon, and social share image per section 12

Documentation:

- `docs/architecture/frontend_design.md` — this design artifact (GFM)

### 2. Structure

- Page hierarchy: page layout (`one_sidebar` / `two_sidebar`) containing header, main content, sidebar, and footer.
- Front page flow: hero, then featured blogs (three-card row joined by an amber thread), then latest pages (compact two-column list with page-fold icons), then upcoming events (horizontal timeline strip with mono dates), then the newsletter box (parchment card with a wax-seal button), then campaign, gallery, and video teasers (staggered grid).
- Tabs: a single pill-and-underline tab bar with mono counters; horizontally scrollable with edge fade on narrow screens; wrapping to a two-row grid on wide screens; the active tab carries an amber glow and a constellation dot.
- Widgets: each widget becomes a panel card with a corner ornament, a small mono eyebrow label, and a hairline amber border; widget headers get a subtle icon; drag handles and the widget menu restyle to match.
- Sidebar: sticky translucent glass column on desktop (>= 1024px) scrolling independently of the main column; a two-column widget grid below the main content on tablets (768-1023px); a single-column stack with collapsible widget panels (native `<details>`) on phones (< 768px). The sidebar never overlaps content, never traps scroll, and keeps a 44px minimum touch target on every control.
- Extension interfaces: campaign cards overlap slightly with a thread connecting them; gallery pages use a masonry-like staggered grid; video pages use a cinematic card with a play overlay; the thewire composer carries photo and video share buttons below the input box.
