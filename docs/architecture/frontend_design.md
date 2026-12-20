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

### 5. Color & Theme

Dark theme. Deep indigo (`#0E1230` / `#141A3D`) base, warm parchment (`#F5EDE0`) text, candlelight amber (`#F2A93B`) primary accent, soft rose (`#E58A8A`) secondary, sage (`#8FB89A`) tertiary for success. CSS variables for all, including a raised surface token for widgets and a translucent token for the sticky sidebar.

### 6. Motion

Page load with staggered star-like reveals (opacity + translateY, animation-delay); hover on cards lifts with a soft amber glow; thewire composer focus draws a constellation line; tab switches slide an amber underline between labels; widget panels fade in as they enter the viewport; scroll-triggered fade-ins for gallery grids and the events timeline; reduced-motion fallback disables all transforms.

### 7. Spatial Composition

Asymmetric editorial grid. Front page flow: hero with offset serif headline and constellation diagram, then featured blogs as an editorial three-card row joined by an amber thread, then latest pages as a compact two-column list with page-fold icons, then upcoming events as a horizontal timeline strip with mono dates, then the newsletter box as a parchment card with a wax-seal button, then campaign, gallery, and video teasers in a staggered grid. Gallery pages use a masonry-like staggered grid; campaign cards overlap slightly with a thread connecting them.

Tabs: a single pill-and-underline tab bar (owner profile, group, and settings tabs) with mono counters, horizontally scrollable with edge fade on narrow screens, wrapping to a two-row grid on wide screens; the active tab carries an amber glow and a constellation dot.

Widgets: each widget becomes a panel card with a corner ornament, a small mono eyebrow label, and a hairline amber border; widget headers get a subtle icon; widget content inherits the parchment-on-indigo contrast; drag handles and the widget menu restyle to match.

Sidebar: a sticky, translucent glass column on desktop (>= 1024px) that scrolls independently of the main column; on tablets (768-1023px) it collapses to a two-column widget grid below the main content; on phones (< 768px) it becomes a single-column stack with collapsible widget panels (native `<details>` or a disclosure button) so the page stays short. The sidebar never overlaps content, never traps scroll, and keeps a 44px minimum touch target on every control.

### 8. Backgrounds & Visual Details

Subtle sacred geometry line patterns (SVG, low opacity), grain overlay, radial gradient glow behind the hero, thin 1px borders in amber at 20% opacity, decorative corner ornaments on cards and widget panels, a faint starfield behind the events timeline, and a soft backdrop blur on the sticky sidebar.

### 9. Branding Integration

Contextual Integration: a small "Spiritual Family Online" signature in the footer ornament with a constellation dot, linking to <https://spiritualfamily.online/> in a new tab (`target="_blank"`); subtle, muted amber. The same mark appears once, small, at the foot of the sidebar on desktop.

### 10. Framework Alignment

Elgg 7.1.4 plugin skeleton with an `elgg-plugin.php` manifest, `views/default/` overrides only (no core edits), CSS via a theme CSS view registered through view extensions, ESM for any JS per modern-web-guidance, PHP 8.5 strict types per php-best-practices, GFM for the design artifact. Front page sections read from the confirmed plugins: `coldtrick/blog_tools` v18.0, core pages, `coldtrick/event_manager` v22.0.1, `coldtrick/newsletter` v13.1.2. Tabs and widgets override Elgg's existing navigation and widget views rather than replacing the widget system; the sidebar layout uses CSS grid with container queries and native disclosure for the mobile collapse, no JS required for the responsive behavior.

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
- `views/default/{page/elements,page/layouts,navigation,widgets,object,resources}/.gitkeep` — override directory structure ready to receive theme overrides

Front page (S1.16 step 5):

- `views/default/resources/index.php` — theme-controlled front page (exact path confirmed against the installed `custom_index` plugin during implementation)
- `views/default/spiritual_family_theme/front/` — `hero.php`, `featured_blogs.php`, `latest_pages.php`, `upcoming_events.php`, `newsletter.php`, `teasers.php`

Shell: tabs, widgets, sidebar (S1.16 steps 5, 7, 8):

- `views/default/navigation/tabs.php` — pill-and-underline tab bar override
- `views/default/page/elements/sidebar.php` — sticky glass sidebar override
- `views/default/page/layouts/one_sidebar.php`, `two_sidebar.php` — responsive grid layout overrides
- `views/default/page/elements/header.php`, `footer.php` — header (brand mark, nav) and footer (branding signature) overrides
- `views/default/page/elements/widget.php` — widget panel card wrapper override (exact path confirmed during implementation)
- `views/default/spiritual_family_theme/widgets/panel.php` — shared widget panel wrapper

Extension interfaces (S1.16 step 8):

- `views/default/object/campaign_contribution/` — campaign card override (exact paths confirmed against `sbw_campaigns` during implementation)
- `views/default/object/album/` — gallery card override (exact paths confirmed against `tidypics` during implementation)
- `views/default/object/video/` — video card override (exact paths confirmed against `videos` during implementation)
- `views/default/thewire/` — thewire composer override with photo and video share buttons below the input box (exact paths confirmed against core `thewire` during implementation)

Documentation:

- `docs/architecture/frontend_design.md` — this design artifact (GFM)

### 2. Structure

- Page hierarchy: page layout (`one_sidebar` / `two_sidebar`) containing header, main content, sidebar, and footer.
- Front page flow: hero, then featured blogs (three-card row joined by an amber thread), then latest pages (compact two-column list with page-fold icons), then upcoming events (horizontal timeline strip with mono dates), then the newsletter box (parchment card with a wax-seal button), then campaign, gallery, and video teasers (staggered grid).
- Tabs: a single pill-and-underline tab bar with mono counters; horizontally scrollable with edge fade on narrow screens; wrapping to a two-row grid on wide screens; the active tab carries an amber glow and a constellation dot.
- Widgets: each widget becomes a panel card with a corner ornament, a small mono eyebrow label, and a hairline amber border; widget headers get a subtle icon; drag handles and the widget menu restyle to match.
- Sidebar: sticky translucent glass column on desktop (>= 1024px) scrolling independently of the main column; a two-column widget grid below the main content on tablets (768-1023px); a single-column stack with collapsible widget panels (native `<details>`) on phones (< 768px). The sidebar never overlaps content, never traps scroll, and keeps a 44px minimum touch target on every control.
- Extension interfaces: campaign cards overlap slightly with a thread connecting them; gallery pages use a masonry-like staggered grid; video pages use a cinematic card with a play overlay; the thewire composer carries photo and video share buttons below the input box.
