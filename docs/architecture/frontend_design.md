# Frontend Design: Spiritual Family Online Theme

Design artifact for the Spiritual Family Network theme plugin (`spiritual_family_theme`) on Elgg 7.1.4 with PHP 8.5.13. This artifact records the approved design direction and the approved design plan that later phases load from file. It adopts a modern, card-based social network concept (clean light canvas, white card surfaces, indigo primary accent) with Elgg 7's built-in dark color scheme derived from the same design tokens.

## Design Direction

### 1. Purpose

A member-facing social home for the Spiritual Family Network where members share posts, photos, videos, and support campaigns. The theme gives the Activity/River page, User Profile, Group, and front page one clean, modern, card-based language: a 3-column desktop shell with sticky top navigation and a collapsible left sidebar, a shared post-card grammar, and hero cards for profiles and groups. The thewire composer keeps its photo and video share buttons directly below the input box. This direction supersedes the earlier "celestial editorial" dark indigo/amber direction; the S1.16 theme skeleton still implements that earlier direction (see section 13, Migration Note).

### 2. Tone

Clean editorial social: a calm daylight canvas of white cards over `#f4f6f9`, generous whitespace, crisp hairlines, and one committed indigo accent (`#5e6ad2`). Not maximalist, not playful, and not dark by default.

### 3. Differentiation

One shared card grammar everywhere. Every post, profile, group, and right-rail row repeats the same header rhythm (circular avatar, bold name, `@username` pill, relative timestamp), a collapsible left sidebar that shrinks to an icon rail, and profile/group hero cards whose 140px avatar overlaps a 220px cover. Profile, Group, and Activity read as one product rather than three plugins.

### 4. Typography

- Display: `"Sora"` variable sans, self-hosted WOFF2, for headings, the brand, and display names. Fallback stack: `"Sora", "Avenir Next", "Segoe UI", system-ui, sans-serif`.
- Body and UI: `"Instrument Sans"` variable, self-hosted WOFF2. Fallback stack: `"Instrument Sans", "Helvetica Neue", Arial, sans-serif`.
- Mono: `"JetBrains Mono"` for counters, timestamps, and badges. Fallback stack: `"JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, monospace`.
- Loading: `font-display: swap`; preload only Sora 600 and Instrument Sans 400; `font-size-adjust: from-font` on the body so the fallback stack keeps the same visual size while the web fonts load.
- Sizing: `rem` font sizes; unitless `line-height` (1.5 body, 1.15 display); `clamp()` for display sizes with the maximum no more than 2.5 times the minimum; `max-inline-size: 60ch` on prose blocks.
- Wrapping: `text-wrap: balance` on headings, `text-wrap: pretty` on body prose, `overflow-wrap: break-word` on user-generated content.
- Scale: `--text-xs: 0.75rem`, `--text-sm: 0.875rem`, `--text-base: 0.9375rem`, `--text-lg: 1.125rem`, `--text-xl: 1.5rem`.

### 5. Color & Theme

Two schemes from one token list: light is the default scheme, and `dark` is Elgg 7's built-in dark color scheme.

Light scheme:

- Surfaces: `--color-bg-page: #f4f6f9`, `--color-bg-surface: #ffffff`, `--color-bg-input: #f8f9fb`, `--color-bg-hover: #f0f2f5`, `--color-bg-active-nav: linear-gradient(90deg, #e8edff 0%, #f4f6ff 100%)`
- Brand: `--color-primary: #5e6ad2` (4.7:1 on white, and white text on it clears AA), `--color-primary-hover: #4f5ab8`, `--color-accent-story: #2ea4c9`
- Badges: `--color-badge-new-bg: #d1fae5`, `--color-badge-new-text: #059669`
- Text: `--color-text-primary: #1a1d21`, `--color-text-secondary: #65676b`, `--color-text-muted: #6b6e72` (darkened from the concept's `#8a8d91`, only 3.3:1, so metadata and placeholders clear AA)
- Borders: `--color-border: #e4e6eb`, `--color-border-subtle: #ebedf0`

Dark scheme (`dark` key in the plugin `theme` section):

- Surfaces: page `#0f1117`, surface `#171a21`, input `#1f232c`, hover `#242a35`
- Brand: primary `#8b95ee`, primary hover `#a2aaf5`, story ring `#4fc3e8`
- Text: primary `#f2f4f7`, secondary `#a8adb7`, muted `#8d93a0`
- Borders: `#2a2f3a`, subtle `#333a47`

Contrast rules:

- Primary is never body text over an image or a colored surface. White text on `--color-primary` clears AA (4.7:1), and the lifted dark-scheme primary (`#8b95ee`) stays at or above 4.5:1 on dark surfaces.
- State is never carried by color alone: the active tab pairs bold primary text and its 3px underline with `aria-current="page"` (or `aria-selected` for in-page tabs); badges pair color with text.
- Focus is always visible: `outline: 2px solid var(--color-primary)` with `outline-offset: 2px` on `:focus-visible`, in both schemes.
- `color-scheme: light dark` is declared on `:root` so form controls and scrollbars match the active scheme.
- `@media (forced-colors: active)` gives tab underlines, card borders, the focus ring, and the constellation dot system colors (`CanvasText`, `LinkText`, `Highlight`) so they survive High Contrast mode.
- Tints use `color-mix(in oklab, var(--token), white 12%)` in the light scheme and `color-mix(in oklab, var(--token), black 12%)` in the dark scheme, never adjusting the lightness channel in `oklch`.
- Elgg wiring: the `theme` section of `elgg-plugin.php` defines the light scheme as default and the scheme keyed `dark` as the site's dark mode (per `.agent/specs/elgg/rules/themes.md`). A site administrator enables the user choice, and each user chooses dark mode or auto detection in personal settings. The header toggle button mirrors that setting. The exact core endpoint and settings field are confirmed against the installed `elgg/elgg` source during implementation.

### 6. Motion

Restrained, compositor-only motion: feed cards and sidebar widgets reveal on entry (opacity plus a small translateY), post cards lift their shadow on hover, the left sidebar collapses to its icon rail, the tab underline slides between active tabs, and the stories strip scrolls with native scroll snap.

Implementation rules:

- Only `opacity` and `transform` (including the individual `translate` and `scale` properties) are animated, so the work stays on the compositor.
- Feed-card reveal, story strip, and widget-card reveals use `IntersectionObserver` adding a class, not a scroll listener; the observer disconnects after the first reveal.
- Card hover lift: 160ms ease-out shadow/transform. Sidebar collapse: 200ms width/translate. Tab underline: transform transition between tab positions.
- Stories strip uses `scroll-snap-type: x mandatory` with `scroll-snap-align: start` on each item, so no script is required for the snap.
- Scroll-bound decorative effects may use `animation-timeline: scroll()` behind `@supports (animation-timeline: scroll())`, with the static state as the default.
- Reduced motion: every animation is declared inside `@media (prefers-reduced-motion: no-preference)` so the static state is the default and no `animation: none` override is needed. Non-motion transitions (color, background-color) stay enabled.
- No auto-running animation lasts more than five seconds without a visible pause control; nothing flashes more than three times per second.
- Elements that animate in must end in their final visible state, so content is never left at `opacity: 0`.
- The tab underline transition is wrapped in `@media (prefers-reduced-motion: no-preference)`; without it the underline jumps directly to the new tab.

### 7. Spatial Composition

Global shell:

- Sticky top header, 64px tall (`--header-height`), white surface with a bottom hairline. Three flex zones: left = brand mark plus site name and inline primary nav (`Profile`, `Connections`); center = wide pill search mapped to Elgg's `search/search_box`; right = current user's 32px circular avatar plus display name, a vertical more menu, a Settings link, and the color-scheme toggle.
- Collapsible left sidebar, 240px wide (`--sidebar-left-width`), sticky below the header, scrolling independently. Top user mini-card (40px avatar, bold name, `@username`), then a vertical nav list: Home (Activity), User Profile, Friend List, Pending Requests, Sent Requests, Suggestions, Bookmarks (with a green `NEW` pill), Stories, Settings. Active item uses `--color-bg-active-nav` and primary text. A floating `<<` toggle on the right border collapses it to a ~72px icon rail. Bottom section after a divider: Contact and Logout, then the brand signature.

Activity / River page, 3 columns `[240px] | [minmax(0, 1fr), max 720px centered] | [280px]` with 20px gap:

- Center: Stories strip card (56px circular avatars, 2px `#2ea4c9` ring with white inner gap, first item "Add Story" with a `+` badge, chevron scroll buttons); "What's on your mind?" composer card (40px avatar, soft gray textarea with placeholder `Share your thoughts {Name}..`, footer with pill buttons `Add Photo`, `# Hashtags`, `Emoji` on the left and the primary `Post` button on the right, mapped to thewire's post form at `thewire/add`, with the photo and video share buttons kept directly below the input box); then feed post cards per the shared card grammar.
- Right rail (280px): Menu card (My Posts, Settings, Contact), Registered Users list, Suggested Users list with a "Show More" link.

User Profile page, `[240px] | [1fr]`:

- Full-width hero card: 220px cover with translucent dark glass `Edit Cover Image` / `Edit Profile Picture` buttons at bottom right (`rgba(0, 0, 0, 0.55)`, `backdrop-filter: blur(4px)`, white text); 140px circular avatar overlapping the cover bottom-left (`margin-top: -70px`, 4px white border, subtle shadow); identity row with 24px bold name, `@username`, short bio, `Joined: M/D/YYYY`, and a right-aligned primary action button (`Your Profile` or `Edit Profile` / `Add Friend` by viewer permissions); icon tab bar at the card bottom (Profile, Profile Info, Friend List, Followers, Following, Posts) with a 3px primary underline on the active tab.
- Lower content grid, two columns (~68% main feed | ~32% right rail): the feed reuses the exact post-card styling; the right rail is a "People also viewed" card with 36px avatars, name, two-line truncated bio, and a circular `+` outline button.

Group page, adapting the profile pattern:

- Group hero card: full-width cover with `Edit Cover Image` / `Edit Group Icon` for owners/admins; 140px rounded-square (16px radius) avatar to subtly differentiate from users; group name (24px bold), visibility badge (e.g. `Public Group`), short description, member count and creation date; right primary action button (`Join Group` / `Leave Group` / `Manage Group`); icon tabs (Activity, Discussions, Files, Pages, Members, Info).
- Lower content grid (~68% | ~32%): left = group composer (if member) plus group activity/discussion cards in the feed grammar; right rail = Group Members and Related Groups, reusing the "People also viewed" row layout.

Front page: hero with brand headline and hero image, then featured blogs, latest pages, upcoming events, the newsletter box, and campaign, gallery, and video teasers, all using the same card grammar and tokens (restyled from the S1.16 structure, content unchanged).

Responsive behavior (mobile-first `min-width` media queries at `50rem` and `80rem`, plus a container query on the layout wrapper for the 3-column threshold; viewport media queries remain the outer fallback):

- Desktop (> 1100px): full 3-column Activity layout; 2-column inner grid on Profile and Group; right rail visible; left sidebar expanded.
- Tablet (768px-1100px): right sidebar hidden or moved below the main content; left sidebar collapsed to the icon rail.
- Mobile (< 768px): single column; left sidebar becomes a slide-out drawer (native popover/disclosure, no mandatory JS); header nav condenses; profile/group tabs scroll horizontally without wrapping with edge fade.

Shared mechanisms: sticky column uses `position: sticky`, `max-block-size: 100dvh`, `overflow-y: auto`, `scrollbar-gutter: stable`, and `overscroll-behavior: contain`. Clipping uses `overflow: clip` rather than `hidden` where no scrolling is wanted. The glass effect is `backdrop-filter: blur(12px)` over a translucent surface token, with `@supports not (backdrop-filter: blur(1px))` falling back to the opaque surface token so text contrast never depends on what sits behind it. Mobile sidebar disclosure uses native `<details>`/`<summary>`, so keyboard behavior comes from the platform.

Tabs: a single pill-and-underline tab bar with mono counters, horizontally scrollable with edge fade on narrow screens, wrapping to a two-row grid on wide screens; the active tab carries primary text and a 3px primary underline. Tab underline mechanism: the underline is a `::before` pseudo-element on the tab list, tethered to the active item with `anchor-name: --active` on the active tab and `position-anchor: --active` plus `anchor(self-start)`/`anchor(self-end)` insets on the pseudo-element. Anchor positioning is not Baseline (no Firefox support), so `@supports not (position-anchor: --active)` hides the pseudo-element and draws a static `border-block-end` on the active tab instead. The visual state is always paired with `aria-current="page"` (or `aria-selected` for in-page tabs) so assistive technology gets the state without the underline. The underline transition sits inside `@media (prefers-reduced-motion: no-preference)`.

Gallery grid: native masonry (grid lanes) is not Baseline, so the default is a CSS grid with `grid-auto-flow: dense` and `repeat(auto-fill, minmax(240px, 1fr))` tracks, which packs varied heights without a script. Native masonry is layered on behind `@supports (grid-template-rows: masonry)` so browsers that ship it get true packing and everyone else keeps the dense grid. `grid-auto-flow: dense` is never applied to a container whose children carry a meaningful reading order; gallery tiles are links, so the visual reorder is acceptable there and nowhere else.

Spacing: an 8-point grid for every margin and padding, expressed in `rem` fractions (`0.5rem = 8px`), with a 44px minimum touch target on every control and z-index increments of 1.

### 8. Backgrounds & Visual Details

- Page canvas `#f4f6f9`; every surface is a white card with `border-radius: 12px`, `box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.03)`, and a 1px `#e4e6eb` hairline.
- No decorative noise and no gradients on white surfaces, except the active nav item's `--color-bg-active-nav` gradient.
- Story rings: a 2px `--color-accent-story` ring with a 2px white inner gap around 56px avatars.
- Profile and group cover: full-bleed image with a subtle bottom scrim only behind the translucent glass edit buttons (`rgba(0, 0, 0, 0.55)`, `backdrop-filter: blur(4px)`, opaque fallback per section 11).
- Avatar sizes: 32px (header), 36px (right-rail rows), 40px (feed cards, composer, sidebar mini-card), 56px (stories strip), 140px (profile and group hero), each with a 1px inner ring so edges read on white.
- Scrollbars styled to match both schemes with `scrollbar-width` and `scrollbar-color`.

### 9. Branding Integration

Contextual Integration: a small "Spiritual Family Online" signature with a constellation dot at the foot of the left sidebar on desktop and in the footer, plus the compact brand mark in the header's left zone. It links to <https://spiritualfamily.online/> in a new tab (`target="_blank" rel="noopener"`), in muted secondary color, and never competes with navigation.

### 10. Framework Alignment

Elgg 7.1.4 on PHP 8.5.13. `elgg-plugin.php` manifest with a `theme` section (light scheme as default, `dark` scheme, CSS variables) and `view_extensions` wiring the theme CSS; overrides only under `src/mod/spiritual_family_theme/views/default/`, no core edits. ESM per `.agent/specs/modern-web-guidance/SKILL.md`; PHP 8.5 strict types per php-best-practices; GFM for this design artifact. Front page sections read from the confirmed plugins: `coldtrick/blog_tools` v18.0, core pages, `coldtrick/event_manager` v22.0.1, `coldtrick/newsletter` v13.1.2. Tabs and widgets override Elgg's existing navigation and widget views rather than replacing the widget system; the sidebar layout uses CSS grid with container queries and native disclosure for the mobile drawer, with no JS required for the responsive behavior.

### 11. Browser Support Policy

Default target: Baseline Widely available. A feature that is not Baseline Widely available ships behind `@supports` with a working static fallback, never as the only path. No JavaScript polyfill is loaded for any of these; every fallback is CSS-only so the page renders without script.

| Feature | Support note | Fallback |
| :--- | :--- | :--- |
| Anchor positioning (tab underline) | Not Baseline; no Firefox support | `@supports not (position-anchor: --active)` draws a static `border-block-end` on the active tab |
| Native masonry (`grid-template-rows: masonry`) | Not Baseline; Safari only | Dense CSS grid with `grid-auto-flow: dense` |
| `backdrop-filter` (cover edit buttons, sidebar glass) | Widely available | `@supports not (backdrop-filter: blur(1px))` uses the opaque surface token |
| `animation-timeline: scroll()` | Not universally available | Static state; the effect is decorative only |
| Container queries | Widely available | Viewport media queries as the outer fallback |
| `prefers-color-scheme` auto-detection for dark mode | Widely available | The Elgg `dark` scheme stays manually selectable from the header toggle and personal settings |

### 12. Asset Inventory

Every image asset the theme needs, with format, dimensions, and where it is used. Assets live in `src/mod/spiritual_family_theme/graphics/` and are served through `elgg_get_simplecache_url()` for CSS-referenced files and `elgg_normalize_url()` for head-referenced files.

| Asset | Format | Dimensions | Used in |
| :--- | :--- | :--- | :--- |
| Brand logo | SVG, with a 512×512 PNG fallback | Vector, 40px tall in the header | `page/elements/header.php` brand mark; `og:image` fallback |
| Hero image | AVIF with a WebP fallback | 1600×900, 16:9 | Front page hero, paired with the display headline; `fetchpriority="high"` |
| Favicon | SVG `rel="icon"` plus a 32×32 PNG and a 180×180 `apple-touch-icon` | 32×32, 180×180 | `page/elements/head.php` override |
| Social share image | PNG | 1200×630 | `og:image` and `twitter:image` in the head override |

Rules: every `<img>` carries explicit `width` and `height`; the hero image is the only `fetchpriority="high"` resource on the front page; no asset is loaded from a third-party origin.

### 13. Migration Note

The S1.16 theme skeleton currently implements the earlier "celestial editorial" direction: dark indigo canvas, Fraunces/Karla/IBM Plex Mono, amber glows, constellation threads, parchment newsletter card, and the `sft-marker`/`sft-front-*` markers. This artifact supersedes that direction. Migrating the existing theme to this artifact is future theme work and must:

- replace the old token set and font stack with the tokens in sections 4 and 5
- drop the parchment newsletter treatment, the starfield, and the amber glow effects while keeping the front page section order
- restyle the S1.16 markers to the shared card grammar
- keep `custom_index` deactivated or overridden, with no core edits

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
- `views/default/{page/elements,page/layouts,navigation,object,resources}/.gitkeep` — override directory structure ready to receive theme overrides; the `widgets/` directory arrives with S1.18

Front page (S1.16 step 5):

- `views/default/resources/index.php` — theme-controlled front page (exact path confirmed against the installed `custom_index` plugin during implementation)
- `views/default/spiritual_family_theme/front/` — `hero.php`, `featured_blogs.php`, `latest_pages.php`, `upcoming_events.php`, `newsletter.php`, `teasers.php`

Shell: header, sidebar, layout (not delivered by S1.16, whose scope was the skeleton):

- `views/default/page/elements/header.php` — sticky 64px header override: brand mark plus site name, inline primary nav (`Profile`, `Connections`), search box mapped to `search/search_box`, user avatar and name, more menu, Settings link, and the color-scheme toggle button
- `views/default/page/elements/sidebar.php` — collapsible 240px left sidebar override: user mini-card, primary nav list with the active gradient state, `NEW` badge on Bookmarks, `<<` rail toggle, Contact and Logout, brand signature
- `views/default/page/elements/footer.php` — footer carrying the branding signature
- `views/default/navigation/tabs.php` — pill-and-underline tab bar override
- `views/default/page/layouts/one_sidebar.php`, `two_sidebar.php` — responsive grid layout overrides (240px sidebar plus main; 3-column Activity variant)
- `views/default/page/elements/widget.php` — widget panel card wrapper override (exact path confirmed during implementation)
- `views/default/spiritual_family_theme/widgets/panel.php` — shared widget panel wrapper
- `views/default/spiritual_family_theme/theme.css` additions — light and dark token sets, plus the `theme` section entries in `elgg-plugin.php` that register both schemes
- `views/default/spiritual_family_theme/theme.mjs` additions — sidebar collapse state, tab underline tracking, color-scheme toggle mirroring Elgg's user preference

Activity / River page:

- `views/default/resources/river.php` — 3-column grid wrapper (`240px | minmax(0, 1fr) max 720px | 280px`)
- `views/default/spiritual_family_theme/river/stories.php` — stories strip card
- `views/default/spiritual_family_theme/river/composer.php` — "What's on your mind?" card wrapping the `thewire/add` form, with the photo and video share buttons directly below the input box
- `views/default/object/thewire.php` (exact path confirmed against core `thewire` during implementation) — feed post card in the shared card grammar
- `views/default/spiritual_family_theme/river/right-rail.php` — Menu card, Registered Users, Suggested Users

User Profile page:

- `views/default/resources/profile/view.php`, `views/default/profile/wrapper.php`, `views/default/profile/owner_block.php`, `views/default/profile/details.php` — hero card (220px cover, overlapping 140px avatar, identity row, action button, icon tab bar) and the 68/32 lower grid
- `views/default/spiritual_family_theme/profile/people_also_viewed.php` — right rail card

Group page:

- `views/default/resources/groups/profile.php`, `views/default/groups/profile/layout.php`, `views/default/groups/profile/summary.php`, `views/default/groups/sidebar/members.php` — group hero variant (16px rounded-square avatar, visibility badge, member count, tabs) and the reused two-column lower grid
- `views/default/spiritual_family_theme/groups/related.php` — Group Members and Related Groups rail

Extension interfaces (S1.16 step 8, delivered as a `view` event wrapper rather than copied views):

- `classes/SpiritualFamily/Theme/ViewWrapper.php` — maps `object/campaign` → `sft-campaign-card`, `object/album` → `sft-gallery-card`, `object/videos` → `sft-video-card`; registered under `events` in `elgg-plugin.php`
- `views/default/object/campaign.php`, `views/default/object/album.php`, `views/default/object/videos.php` — the plugin views the wrapper targets (read-only; never copied into the theme)
- `views/default/thewire/` — thewire composer override with photo and video share buttons below the input box (S1.18; exact paths confirmed against core `thewire` during implementation)

Head and assets (S1.18):

- `views/default/page/elements/head.php` — favicon links and `og:image`/`twitter:image` meta
- `graphics/` — logo, hero image, favicon, and social share image per section 12

Documentation:

- `docs/architecture/frontend_design.md` — this design artifact (GFM)

### 2. Structure

- Page hierarchy: page layout (`one_sidebar` / `two_sidebar`) containing the sticky header, the collapsible left sidebar, main content, the right rail where present, and the footer.
- Global shell: 3-zone header (brand plus nav | search | user avatar, name, more, Settings, color-scheme toggle) above a 240px collapsible sidebar that becomes a ~72px icon rail.
- Activity / River page: 3-column grid `[240px] | [minmax(0, 1fr) max 720px centered] | [280px]`, gap 20px. Center = stories strip, composer card (thewire form with photo and video share buttons below the input box), feed cards. Right = Menu card, Registered Users, Suggested Users.
- User Profile page: full-width hero card (220px cover, overlapping 140px circular avatar, identity row, action button, icon tab bar) above a two-column lower grid (~68% feed | ~32% "People also viewed").
- Group page: same hero architecture with a 16px rounded-square 140px avatar, visibility badge, member count, and tabs (Activity, Discussions, Files, Pages, Members, Info), above the same two-column lower grid (composer if member + activity cards | Group Members and Related Groups).
- Front page flow: hero with brand headline and hero image, then featured blogs, latest pages, upcoming events, the newsletter box, then campaign, gallery, and video teasers, all using the shared card grammar.
- Tabs: a single pill-and-underline tab bar with mono counters; horizontally scrollable with edge fade on narrow screens; wrapping to a two-row grid on wide screens; the active tab carries primary text and a 3px primary underline with `aria-current="page"` (or `aria-selected` for in-page tabs).
- Widgets: each widget is a panel card with the mono eyebrow label and hairline border; widget headers get a subtle icon; drag handles and the widget menu restyle to match.
- Sidebar: sticky below the header and scrolling independently; expands to 240px on desktop, collapses to the icon rail on tablet, and becomes a slide-out drawer on phone. The sidebar never overlaps content, never traps scroll, and keeps a 44px minimum touch target on every control.
- Extension interfaces: campaign, gallery, and video teasers share the card grammar and their avatars and covers use the same radii; thewire composer carries the photo and video share buttons below the input box.
- Responsive behavior: mobile-first `min-width` media queries at `50rem` and `80rem` plus a container query on the layout wrapper for the 3-column threshold; viewport media queries remain the outer fallback. Desktop (> 1100px) shows the full layout, tablet (768px-1100px) collapses the left sidebar and moves the right rail below the main content, and mobile (< 768px) is single-column with a slide-out sidebar drawer and horizontally scrollable profile/group tabs.
