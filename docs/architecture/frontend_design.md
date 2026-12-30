# Frontend Design: Spiritual Family Online Theme

Design artifact for the Spiritual Family Network theme plugin (`spiritual_family_theme`) on Elgg 7.1.4 with PHP 8.5.13. This artifact records the approved design direction and the approved design plan that later phases load from file. It adopts a modern, card-based social network concept (clean light canvas, white card surfaces, indigo primary accent) with Elgg 7's built-in dark color scheme derived from the same design tokens.

## Design Direction

### 1. Purpose

A member-facing social home for the Spiritual Family Network where members share posts, photos, videos, and support campaigns. The theme gives the Activity/River page, User Profile, Group, and front page one clean, modern, card-based language: a 3-column desktop shell with sticky top navigation and a collapsible left sidebar, a shared post-card grammar, and hero cards for profiles and groups. The thewire composer keeps its photo and video share buttons directly below the input box. This direction supersedes the earlier "celestial editorial" dark indigo/amber direction; the S1.16 theme skeleton still implements that earlier direction (see section 13, Migration Note).

### 2. Tone

"Daylight Orbit": a daylight interface with night-sky windows. Working areas stay calm, with white cards over `#f5f6fa`, generous whitespace, crisp hairlines, and one committed indigo accent (`#5e6ad2`). Space imagery appears only through "windows": the front page hero, profile and group covers, and the call to action. The interface is not dark by default.

### 3. Differentiation

One shared card grammar everywhere. Every post, profile, group, and right-rail row repeats the same header rhythm (avatar, bold name, `@username` pill, relative timestamp), so Profile, Group, and Activity read as one product rather than three plugins.

Signature elements:

- **Planet icons:** each feature has its own CSS-shaded sphere, with no extra image files.
- **Orbit rings:** member avatars in the stories strip carry a teal, blue, and pink ring taken from the logo's planets.
- **Photo galaxy:** public member photos form a tilted wall that rises out of the front page hero.
- **Orbit dot:** a small dot sits on the active tab's underline and in the brand signature.
- **Giant wordmark:** a pale "Spiritual Family" sits behind the newsletter form.

### 4. Typography

- Display: `"Sora"` variable sans, self-hosted WOFF2, for headings, the brand, and display names. Fallback stack: `"Sora", "Avenir Next", "Segoe UI", system-ui, sans-serif`.
- Body and UI: `"Instrument Sans"` variable, self-hosted WOFF2. Fallback stack: `"Instrument Sans", "Helvetica Neue", Arial, sans-serif`.
- Mono: `"JetBrains Mono"` for counters, timestamps, and badges. Fallback stack: `"JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, monospace`.
- Loading: `font-display: swap`; preload only Sora 600 and Instrument Sans 400; `font-size-adjust: from-font` on the body so the fallback stack keeps the same visual size while the web fonts load.
- Sizing: `rem` font sizes; unitless `line-height` (1.5 body, 1.15 display); `clamp()` for display sizes with the maximum no more than 2.5 times the minimum; `max-inline-size: 60ch` on prose blocks.
- Wrapping: `text-wrap: balance` on headings, `text-wrap: pretty` on body prose, `overflow-wrap: break-word` on user-generated content.
- Scale: `--text-xs: 0.75rem`, `--text-sm: 0.875rem`, `--text-base: 0.9375rem`, `--text-lg: 1.125rem`, `--text-xl: 1.5rem`, `--text-hero: clamp(2.5rem, 5vw, 4.5rem)`.
- Front page heading pair: one bold Sora line (700), then one regular Instrument Sans italic line (400), inside a single heading element. Self-host the Instrument Sans italic WOFF2 as well, so the browser never fakes the slant.

### 5. Color & Theme

Two schemes from one token list: light is the default scheme, and `dark` is Elgg 7's built-in dark color scheme.

Light scheme:

- Surfaces: `--color-bg-page: #f5f6fa`, `--color-bg-surface: #ffffff`, `--color-bg-input: #f8f9fb`, `--color-bg-hover: #f0f2f5`, `--color-bg-active-nav: linear-gradient(90deg, #e8edff 0%, #f4f6ff 100%)`
- Brand: `--color-primary: #5e6ad2` (4.7:1 on white), `--color-on-primary: #ffffff`, `--color-primary-hover: #4f5ab8`, `--color-accent-story: #2ea4c9`
- Badges: `--color-badge-new-bg: #d1fae5`, `--color-badge-new-text: #047857`
- Text: `--color-text-primary: #1a1d21`, `--color-text-secondary: #65676b`, `--color-text-muted: #6b6e72` (darkened from the concept's `#8a8d91`, only 3.3:1, so metadata and placeholders clear AA)
- Borders: `--color-border: #e4e6eb`, `--color-border-subtle: #ebedf0`, `--color-border-input: #858a96` (form fields only)
- Planets, shared by both schemes: `--planet-teal: #8ad1cc`, `--planet-blue: #238eca`, `--planet-pink: #e1bcd9`, `--planet-navy: #32519b`

Dark scheme, "Night Orbit" (`dark` key in the plugin `theme` section). The whole interface moves into the hero's night sky: cards lift through lighter navy instead of shadows, planets carry a soft glow, and the photo galaxy fades into the page color.

- Surfaces: page `#0b1020`, surface `#141b2e`, input `#1b2440`, hover `#222d4d`, active nav `linear-gradient(90deg, #222d4d 0%, #1b2440 100%)`
- Brand: primary `#9aa5ff`, text on primary `#0b1020`, primary hover `#b3bbff`, story accent `#4fc3e8`
- Badges: background `#12382f`, text `#6ee7b7`
- Text: primary `#eef2ff`, secondary `#b3bdd8`, muted `#8f9bbd`
- Borders: `#2a3558`, subtle `#222d4d`, input `#66739c`

Contrast rules:

- Primary is never body text over an image or a colored surface. Text on a primary background always uses `--color-on-primary`: white in the light scheme (4.7:1) and `#0b1020` in the dark scheme (about 8.3:1). Never hard-code white on primary.
- State is never carried by color alone: the active tab pairs bold primary text and its 3px underline with `aria-current="page"` (or `aria-selected` for in-page tabs); badges pair color with text.
- Focus is always visible: `outline: 2px solid var(--color-primary)` with `outline-offset: 2px` on `:focus-visible`, in both schemes.
- `color-scheme: light dark` is declared on `:root` so form controls and scrollbars match the active scheme.
- `@media (forced-colors: active)` gives tab underlines, card borders, the focus ring, and the orbit dot system colors (`CanvasText`, `LinkText`, `Highlight`) so they survive High Contrast mode.
- Tints use `color-mix(in oklab, var(--token), white 12%)` in the light scheme and `color-mix(in oklab, var(--token), black 12%)` in the dark scheme, never adjusting the lightness channel in `oklch`.
- Elgg wiring: the `theme` section of `elgg-plugin.php` defines the light scheme as default and the scheme keyed `dark` as the site's dark mode (per `.agent/specs/elgg/rules/themes.md`). A site administrator enables the user choice, and each user chooses dark mode or auto detection in personal settings. The header toggle button mirrors that setting. The exact core endpoint and settings field are confirmed against the installed `elgg/elgg` source during implementation.

### 6. Motion

Restrained, compositor-only motion: feed cards and sidebar widgets reveal on entry (opacity plus a small translateY), post cards rise slightly on hover, the left sidebar collapses to its icon rail, the tab underline and its orbit dot slides between active tabs, the front page photo galaxy tilts gently on scroll, and the stories strip scrolls with native scroll snap.

Implementation rules:

- Only `opacity` and `transform` (including the individual `translate` and `scale` properties) are animated, so the work stays on the compositor.
- Feed-card reveal, story strip, and widget-card reveals use `IntersectionObserver` adding a class, not a scroll listener; the observer disconnects after the first reveal.
- Card hover lift: 160ms ease-out `translateY(-2px)`; the shadow changes instantly.
- Sidebar collapse: the grid column changes width instantly, while the labels fade and shift over 200ms.
- Tab underline: transform transition between tab positions.
- Stories strip uses `scroll-snap-type: x mandatory` with `scroll-snap-align: start` on each item, so no script is required for the snap.
- Photo galaxy: the galaxy plane keeps a static `rotateX(42deg)` tilt by default. Behind `@supports (animation-timeline: view())`, it eases to `rotateX(30deg)` as the section scrolls through the viewport.
- Reduced motion: every animation is declared inside `@media (prefers-reduced-motion: no-preference)` so the static state is the default and no `animation: none` override is needed. Non-motion transitions (color, background-color) stay enabled.
- No auto-running animation lasts more than five seconds without a visible pause control; nothing flashes more than three times per second.
- Elements that animate in must end in their final visible state, so content is never left at `opacity: 0`.
- The tab underline transition is wrapped in `@media (prefers-reduced-motion: no-preference)`; without it the underline jumps directly to the new tab.

### 7. Spatial Composition

Global shell:

- Sticky top header, 64px tall (`--header-height: 4rem`), surface color with a bottom hairline. Three flex zones: left = brand mark plus site name and inline primary nav (`Profile`, `Connections`); center = wide pill search mapped to Elgg's `search/search_box`; right = current user's 32px circular avatar plus display name, a vertical more menu, a Settings link, and the color-scheme toggle.
- Collapsible left navigation, 256px wide (`--sidebar-width: 16rem`), sticky below the header, scrolling independently. It has four parts, in order:
  1. User mini-card: 40px avatar, bold name, `@username`.
  2. Personal links: Home (Activity), Profile, Friends, Pending Requests (`/friends/{username}/pending`), Sent Requests (`/friends/{username}/sent`), Settings.
  3. Feature links, each with its planet icon: Thewire, Blog, Pages, Bookmarks, Files, Members, Photos, Videos, Campaigns, Newsletter, Questions, Events. A link is skipped when its plugin is inactive.
  4. After a divider: Contact, Logout, and the brand signature.
- The active link uses `--color-bg-active-nav`, primary text, a 3px bar on its right edge, and `aria-current="page"`. The `NEW` pill appears only when a link has new content.
- A `<<` button on the right border collapses the navigation to a 72px icon rail (`4.5rem`). Link names stay available to screen readers.

Activity / River page, 3 columns `[256px] | [minmax(0, 1fr), max 720px centered] | [256px]` with 20px gap:

- Stories strip card: the newest members as 80px circular avatars with orbit rings, each linking to a profile. The first item is "Add Photo" with a `+` badge. Chevron buttons scroll the strip.
- Composer card: the original `thewire/add` form with a 48px avatar, the title "What's on your mind?", and the placeholder `Share your thoughts, {Name}`. The Photo and Video buttons sit directly below the input box on the left, with the primary `Post` pill on the right.
- Feed post cards: 48px avatar, bold name, `@username` pill, relative time, the actions the viewer is allowed to use, text, media (max height 24rem), then likes and comments.
- Right rail (256px), four cards in order: Menu (My Posts, Settings, Contact), Meet someone new (newest members with a "Show More" link), Next event, Active campaign. An empty card is not rendered.

User Profile page, `[256px] | [minmax(0, 1fr)]`:

- Cover: full card width, 240px tall on phones and 320px from `48rem`. It shows the member's Elgg header image, or the theme hero image when none is set. Members who can edit the profile see `Edit Cover Image` and `Edit Profile Picture` as dark glass buttons at bottom right.
- Avatar: circular, 144px on phones and 208px from `48rem`, with a 4px surface-color border. It overlaps the cover by half its height (`margin-block-start: -4.5rem`, then `-6.5rem`).
- Identity row: 24px bold name, `@username` pill, short bio, join date, and one primary action on the right (`Edit Profile` or `Add Friend`, by viewer permission).
- Icon tabs: Profile, Posts, Photos, Videos, Blog, Files, Bookmarks, Friends. A tab is skipped when its plugin is inactive.
- Lower grid, `minmax(0, 68fr) minmax(0, 32fr)`: profile content and posts on the left. On the right, a "More members" card with 36px avatars, name, two-line bio, and a round `+` button.

Group page, using the same hero view with these differences:

- Avatar: same sizes, with a 16px rounded-square shape instead of a circle.
- Identity row: group name, visibility badge, member count, short description, creation date, and one primary action (`Join Group`, `Leave Group`, or `Manage Group`, by viewer permission).
- Icon tabs: Activity, Discussions, Pages, Files, Photos, Events, Questions, Members. A tab is skipped when the group has that tool turned off.
- Lower grid: group composer (members only) and activity cards on the left; Group Members, then Related Groups on the right, in the "More members" row layout.

Front page, full width without the left navigation, in this order:

1. Hero: the hero image with the headline at lower right over a dark scrim. The image already contains artwork text at top left, so never crop or cover that corner. On phones, the headline sits below the image.
2. Join card (visitors only): the existing registration form, or the login form when registration is turned off.
3. Photo galaxy: up to 12 public photos on the tilted plane. Hidden when there are none.
4. Four steps: Join, Share, Gather, Give. One active card has an image and white text over a dark scrim.
5. Features: one wide Blog card, then Pages, Questions, and Videos cards.
6. Gather: a wide image with overlapping Event and Campaign cards.
7. Voices: the four latest public Thewire posts as speech bubbles.
8. Call to action: a night-sky window with one primary button.
9. Newsletter: the plugin's own subscription form over the giant wordmark.

Sections 3 to 9 use 24px to 28px corner radii and at least 96px of space between them on desktop (48px on phones).

Responsive behavior (mobile-first `min-width` media queries at `48rem` and `70rem`; container queries only adjust cards inside their own column):

- Phone (below `48rem`): single column; the left navigation becomes a drawer; header nav condenses; profile and group tabs scroll horizontally with edge fade.
- Tablet (`48rem` to `70rem`): the left navigation is the 72px icon rail; the right rail moves below the main content.
- Desktop (`70rem` and up): full 3-column Activity layout; 2-column inner grid on Profile and Group; left navigation expanded.

Shared mechanisms:

- Sticky columns use `position: sticky`, `inset-block-start: var(--header-height)`, `max-block-size: calc(100dvh - var(--header-height))`, `overflow-y: auto`, `scrollbar-gutter: stable`, and `overscroll-behavior: contain`.
- Clipping uses `overflow: clip` rather than `hidden` where no scrolling is wanted.
- The glass effect is `backdrop-filter: blur(12px)` over a translucent surface token, with `@supports not (backdrop-filter: blur(1px))` falling back to the opaque surface token, so text contrast never depends on what sits behind it.
- The phone drawer is the navigation element with the `popover` attribute, opened by a header button with a matching `popovertarget`. The browser supplies Escape and outside-click closing. From `48rem`, CSS sets the same element to `display: block` and `position: sticky`, so the navigation is written once. Browsers without `popover` show it as a normal block above the content.

Tabs: a single pill-and-underline tab bar with mono counters, horizontally scrollable with edge fade on narrow screens, wrapping to a two-row grid on wide screens; the active tab carries primary text and a 3px primary underline. Tab underline mechanism: the underline is a `::before` pseudo-element on the tab list, tethered to the active item with `anchor-name: --active` on the active tab and `position-anchor: --active` plus `anchor(self-start)`/`anchor(self-end)` insets on the pseudo-element. Anchor positioning is not Baseline (no Firefox support), so `@supports not (position-anchor: --active)` hides the pseudo-element and draws a static `border-block-end` on the active tab instead. The visual state is always paired with `aria-current="page"` (or `aria-selected` for in-page tabs) so assistive technology gets the state without the underline. The underline transition sits inside `@media (prefers-reduced-motion: no-preference)`.

Orbit dot: an 8px primary-color circle drawn with `::after` on the tab list, anchored to the center of the active tab's underline. It moves with the underline, follows the same reduced-motion rule, and is hidden where anchor positioning is not supported.

Gallery grid: native masonry (grid lanes) is not Baseline, so the default is a CSS grid with `grid-auto-flow: dense` and `repeat(auto-fill, minmax(240px, 1fr))` tracks, which packs varied heights without a script. Native masonry is layered on behind `@supports (grid-template-rows: masonry)` so browsers that ship it get true packing and everyone else keeps the dense grid. `grid-auto-flow: dense` is never applied to a container whose children carry a meaningful reading order; gallery tiles are links, so the visual reorder is acceptable there and nowhere else.

Spacing: an 8-point grid for every margin and padding, expressed in `rem` fractions (`0.5rem = 8px`), with a 44px minimum touch target on every control and z-index increments of 1.

### 8. Backgrounds & Visual Details

- Page canvas uses `--color-bg-page`. Every card uses `--color-bg-surface`, a 12px radius, and a 1px `--color-border` hairline. Light cards add `box-shadow: 0 1px 3px rgb(0 0 0 / 0.05)`; dark cards have no shadow.
- Gradients appear only on planets, orbit rings, the active nav link, image scrims, and the call to action.
- Orbit rings: a 3px teal, blue, and pink `conic-gradient` ring with a 3px surface-color gap around 80px avatars.
- `--color-accent-story` is decorative only and never used for text.
- Cover edit buttons: `rgb(0 0 0 / 0.55)`, white text, `backdrop-filter: blur(4px)`, opaque fallback per section 11.
- Avatar sizes: 32px (header), 36px (right-rail rows), 40px (navigation mini-card), 48px (feed and composer), 80px (stories strip), 144px then 208px (profile and group hero).
- Scrollbars match both schemes with `scrollbar-width` and `scrollbar-color`.

Feature styling. Each planet is a CSS radial gradient from the first color to the second, hidden from screen readers because the link text names the feature:

| Feature | Planet colors | Card idea |
| :--- | :--- | :--- |
| Thewire | `#8ad1cc`, `#238eca` | Speech bubble |
| Blog | `#e1bcd9`, `#6872ae` | Cover, title, two-line excerpt |
| Pages | `#cfe3ff`, `#527abd` | Stacked paper edge |
| Bookmarks | `#ffd9a8`, `#d9822b` | Ribbon corner and domain name |
| Files | `#d5dbe5`, `#5b6b82` | File-type tile |
| Members | `#b9e8d0`, `#2f8f6b` | Orbit avatar and Add button |
| Photos | `#ffc9d6`, `#c2476d` | Dense mosaic |
| Videos | `#ffb8a8`, `#c8452f` | 16:9 thumbnail with play disc |
| Campaigns | `#ffe28a`, `#b8860b` | Progress bar with written percentage |
| Newsletter | `#c5d0ff`, `#5e6ad2` | Envelope-flap card |
| Questions | `#d6c8f5`, `#7450b8` | Answer count and solved badge |
| Events | `#a8e6f0`, `#1c7f96` | Tear-off date block |

Every feature list has an empty state: its planet, one sentence, and one action the viewer is allowed to use.

### 9. Branding Integration

Contextual Integration: a small "Spiritual Family Online" signature with an orbit dot at the foot of the left navigation and in the footer, plus the compact brand mark in the header's left zone. The signature links to <https://spiritualfamily.online/> in a new tab (`target="_blank" rel="noopener"`), in muted text color, and never competes with navigation. The header brand mark links to the site's own home page.

### 10. Framework Alignment

- Platform: Elgg 7.1.4 on PHP 8.5.13, with strict types in every PHP class.
- Manifest: `elgg-plugin.php` holds the `theme` section (light default plus `dark`) and the `view_extensions` that load the theme CSS.
- Overrides live only under `src/mod/spiritual_family_theme/views/default/`. Core and plugin files are never edited.
- Each override starts as a copy of the installed view, so menus, permissions, and form security tokens keep working.
- Plugin order: the activity plugin also provides `resources/index.php`, so the theme must sit after it in the plugin order for this front page to win.
- Front page sections read from the confirmed plugins: `coldtrick/blog_tools` v18.0, core pages, `coldtrick/event_manager` v22.0.1, `coldtrick/newsletter` v13.1.2.
- Tabs and widgets restyle Elgg's existing views and keep its widget system.
- The responsive layout uses CSS grid and the native `popover` drawer, so it needs no JavaScript.

### 11. Browser Support Policy

Default target: Baseline Widely available. A feature that is not Baseline Widely available ships behind `@supports` with a working static fallback, never as the only path. No JavaScript polyfill is loaded for any of these; every fallback is CSS-only so the page renders without script.

| Feature | Support note | Fallback |
| :--- | :--- | :--- |
| Anchor positioning (tab underline) | Not Baseline; no Firefox support | `@supports not (position-anchor: --active)` draws a static `border-block-end` on the active tab |
| Native masonry (`grid-template-rows: masonry`) | Not Baseline; Safari only | Dense CSS grid with `grid-auto-flow: dense` |
| `backdrop-filter` (cover edit buttons, sidebar glass) | Widely available | `@supports not (backdrop-filter: blur(1px))` uses the opaque surface token |
| `animation-timeline: view()` (photo galaxy) | Not universally available | The galaxy keeps its static tilt; the effect is decorative only |
| Popover API (phone drawer) | Not supported in older browsers | The navigation shows as a normal block above the content |
| Container queries (cards inside a column) | Widely available | Cards keep their single-column layout |
| `prefers-color-scheme` auto-detection for dark mode | Widely available | The Elgg `dark` scheme stays manually selectable from the header toggle and personal settings |

### 12. Asset Inventory

Every image asset the theme needs. Source files are in `tmp/img/` and are copied to `src/mod/spiritual_family_theme/graphics/` under the same names.

| File in `graphics/` | Source | Dimensions | Used in |
| :--- | :--- | :--- | :--- |
| `logo.svg` | Copy | Vector, 40px tall in the header | Header brand mark |
| `hero.jpg` | Copy | 1440×960, 3:2 | Front page hero, last fallback |
| `hero.webp`, `hero.avif` | Made from `hero.jpg` | 1440×960, 3:2 | Front page hero; `hero.webp` is also the default profile and group cover |
| `favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png` | Copy | As named | Head override |
| `apple-touch-icon.png` | Copy | 180×180 | Head override |
| `android-chrome-192x192.png`, `android-chrome-512x512.png` | Copy | As named | Home screen icons |
| `social-share.png` | Made from `hero.jpg` | 1200×630 | `og:image` and `twitter:image` in the head override |

Rules:

- Map the folder in the `views` section of `elgg-plugin.php`: under `default`, `'spiritual_family_theme/graphics/' => __DIR__ . '/graphics/'`. Then build every URL with `elgg_get_simplecache_url('spiritual_family_theme/graphics/<file>')`. Never write or store these URLs by hand.
- Load the logo with `<img>`, never inline, because its generic `.cls-1` styles could affect the page.
- Every `<img>` carries explicit `width` and `height`.
- The hero image is the only `fetchpriority="high"` resource on the front page.
- No asset is loaded from a third-party origin. The people and photos in the reference mockups are never reused.

### 13. Migration Note

The S1.16 theme skeleton currently implements the earlier "celestial editorial" direction: dark indigo canvas, Fraunces/Karla/IBM Plex Mono, amber glows, constellation threads, parchment newsletter card, and the `sft-marker`/`sft-front-*` markers. This artifact supersedes that direction. The migration is split across two stories.

S1.18 (shell and assets) must:

- replace the old token set and font stack with the tokens in sections 4 and 5
- remove the starfield, constellation threads, and amber glows
- restyle the brand marker with the orbit dot

S1.19 (pages and features) must:

- replace the front page sections with the order in section 7
- replace the parchment newsletter card with the giant wordmark treatment
- keep the registration and login forms for visitors

Both stories keep `custom_index` deactivated or overridden, with no core edits. Night-sky imagery stays inside the "windows" described in section 2.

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

Shell and assets (S1.18):

- `graphics/`: logo, hero, favicons, and social share image per section 12
- `fonts/`: self-hosted WOFF2 files for Sora, Instrument Sans (regular and italic), and JetBrains Mono
- `elgg-plugin.php` additions: `views` mappings for `graphics/` and `fonts/`, the `theme` section with both schemes, and one `view_extensions` entry per CSS file
- `views/default/spiritual_family_theme/css/tokens.css`: font faces and design tokens
- `views/default/spiritual_family_theme/css/components.css`: cards, buttons, chips, planets, and orbit rings
- `views/default/spiritual_family_theme/css/shell.css`: page grid, header, navigation, rail, tabs, widgets, and footer
- `views/default/page/layouts/default.php`: responsive page grid
- `views/default/page/elements/head.php`: favicon links and `og:image`/`twitter:image` meta tags
- `views/default/page/elements/header.php`: sticky 64px header
- `views/default/page/elements/footer.php`: links and brand signature
- `views/default/spiritual_family_theme/shell/nav.php`: left navigation, icon rail, and phone drawer
- `views/default/page/elements/sidebar.php`: right rail
- `views/default/navigation/tabs.php`: tab bar with underline and orbit dot
- `views/default/object/widget.php`: widget card
- `views/default/forms/thewire/add.php`: Thewire composer with Photo and Video buttons below the input box
- `views/default/spiritual_family_theme/theme.mjs` additions: collapse state, color-scheme toggle, and card reveals
- `views/default/spiritual_family_theme/theme.css`, `marker.php`: old celestial styles removed, orbit dot added

Activity page (S1.19):

- `views/default/spiritual_family_theme/css/activity.css`: Activity page styles
- `views/default/resources/activity/all.php`: Activity page; `friends.php`, `group.php`, and `owner.php` in the same folder keep the plugin's versions and inherit the shell
- `views/default/spiritual_family_theme/river/stories.php`: newest members strip with "Add Photo" first
- `views/default/spiritual_family_theme/river/composer.php`: card around the `thewire/add` form
- `views/default/spiritual_family_theme/river/right-rail.php`: Menu, Meet someone new, Next event, and Active campaign cards
- `views/default/object/thewire/summary.php`, `full.php`: Thewire post cards

User Profile page (S1.19):

- `views/default/spiritual_family_theme/css/profile.css`: hero and lower grid styles, shared with groups
- `views/default/spiritual_family_theme/profile/hero.php`: shared user and group hero
- `views/default/spiritual_family_theme/profile/more-members.php`: "More members" card
- `views/default/resources/profile/view.php`, `views/default/profile/wrapper.php`: page and lower grid

Group page (S1.19):

- `views/default/groups/profile/layout.php`, `summary.php`: shared hero and lower grid
- `views/default/groups/sidebar/members.php`: Group Members card
- `views/default/spiritual_family_theme/groups/related.php`: Related Groups card

Home page (S1.19):

- `views/default/spiritual_family_theme/css/front.css`: home page styles
- `views/default/resources/index.php`: section order from section 7, keeping the visitor forms
- `views/default/spiritual_family_theme/front/`: `hero.php` and `newsletter.php` rewritten; `galaxy.php`, `steps.php`, `features.php`, `gather.php`, `voices.php`, and `cta.php` added; `featured_blogs.php`, `latest_pages.php`, `upcoming_events.php`, and `teasers.php` removed once replaced

Extension interfaces (S1.16 step 8, delivered as a `view` event wrapper rather than copied views):

- `classes/SpiritualFamily/Theme/ViewWrapper.php` — maps `object/campaign` → `sft-campaign-card`, `object/album` → `sft-gallery-card`, `object/videos` → `sft-video-card`; registered under `events` in `elgg-plugin.php`
- `views/default/object/campaign.php`, `views/default/object/album.php`, `views/default/object/videos.php` — the plugin views the wrapper targets (read-only; never copied into the theme)

Feature styling (S1.19):

- `views/default/spiritual_family_theme/css/features.css`: one `.sft-feature--<name>` block for each of the 12 features in section 8
- `classes/SpiritualFamily/Theme/ViewWrapper.php` additions: wrapper classes for the remaining feature cards, using view names confirmed against each installed plugin
- `views/default/spiritual_family_theme/components/empty.php`: shared empty state with planet, sentence, and permitted action

Documentation:

- `docs/architecture/frontend_design.md` — this design artifact (GFM)

### 2. Structure

Section 7 of the Design Direction holds the exact sizes and content order. This is the short map:

- Page hierarchy: sticky header, then `page/layouts/default.php` with the left navigation, main content, and the right rail where present, then the footer.
- Activity page: left navigation, then stories strip, composer, and feed, then the right rail.
- User Profile page: left navigation, then the shared hero above the 68/32 lower grid.
- Group page: the same hero with a rounded-square avatar and group tabs, above the same lower grid.
- Front page: full width without the left navigation, using the nine sections in order.
- Tabs: a single pill-and-underline tab bar with mono counters; horizontally scrollable with edge fade on narrow screens; wrapping to a two-row grid on wide screens; the active tab carries primary text and a 3px primary underline with `aria-current="page"` (or `aria-selected` for in-page tabs).
- Widgets: each widget is a card with a mono eyebrow label and hairline border; drag handles and the widget menu restyle to match.
- Left navigation: 256px on desktop, a 72px icon rail on tablet, and a `popover` drawer on phones. Every control keeps a 44px minimum touch target.
- Extension interfaces: campaign, gallery, and video cards share the card grammar.
- Responsive behavior: `min-width` media queries at `48rem` and `70rem` only.

### 3. Atomic Build Steps

Rules for every step:

1. Do one step at a time, in order. Do not start the next step until the check passes.
2. Paths are relative to `src/mod/spiritual_family_theme/`.
3. Before overriding a view, copy the installed view to the same path in the theme. Then change only the markup the step names. Keep every existing variable, menu, permission check, and form field.
4. Start every new class name with `sft-`. Use tokens for colors, never raw hex values outside `tokens.css` and the planet classes.
5. Escape every user-supplied value. Put every visible sentence in `languages/en.php`.

#### S1.18 Step 1: Copy the assets

1. Create the `graphics/` folder.
2. Copy the files marked "Copy" in section 12 from `tmp/img/`.
3. Make `hero.webp` and `hero.avif` from `hero.jpg` at 1440×960.
4. Make `social-share.png`: resize `hero.jpg` to 1200×800, then crop to 1200×630 from the top edge, so the artwork text stays whole.
5. Check: `graphics/` holds 11 files.

#### S1.18 Step 2: Map the assets

1. Open `elgg-plugin.php`.
2. Add a `views` key with a `default` array inside it.
3. In that array, map `'spiritual_family_theme/graphics/'` to `__DIR__ . '/graphics/'`.
4. Clear the Elgg cache.
5. Check: the URL from `elgg_get_simplecache_url('spiritual_family_theme/graphics/logo.svg')` returns HTTP 200.

#### S1.18 Step 3: Add fonts and tokens

1. Create `fonts/`. Add WOFF2 files for Sora, Instrument Sans, Instrument Sans italic, and JetBrains Mono, plus their license files. Record each source and version in the commit body.
2. Map `'spiritual_family_theme/fonts/'` to `__DIR__ . '/fonts/'`, as in Step 2.
3. Create `views/default/spiritual_family_theme/css/tokens.css`. Add one `@font-face` rule per font file, each with `font-display: swap`.
4. In `:root`, add the font stacks and text sizes from section 4, the four planet colors from section 5, and: `--header-height: 4rem`, `--sidebar-width: 16rem`, `--icon-rail-width: 4.5rem`, `--rail-width: 16rem`, `--gap: 1.25rem`, `--card-pad: 1.5rem`, `--radius-card: 0.75rem`, `--radius-window: 1.75rem`.
5. Add every light and dark color from section 5 to the `theme` section of `elgg-plugin.php`, using the format in `.agent/specs/elgg/rules/themes.md`. Use the same token names in both schemes.
6. In `view_extensions`, load `tokens.css` from the same parent view that loads `theme.css`, before it.
7. Check: all font files return HTTP 200, and switching schemes changes the page color from `#f5f6fa` to `#0b1020`.

#### S1.18 Step 4: Build the components

1. Create `views/default/spiritual_family_theme/css/components.css` and load it after `tokens.css`.
2. `.sft-card`: surface background, 1px `--color-border` border, `--radius-card`, `--card-pad`, and the light-scheme shadow from section 8.
3. `.sft-button`: `--color-primary` background, `--color-on-primary` text, `999px` radius, 48px minimum height. `.sft-chip`: input background, `0.5rem` radius, 44px minimum height.
4. `.sft-planet`: 2rem circle with `radial-gradient(circle at 30% 25%, #fff 0 6%, var(--p1) 28%, var(--p2) 100%)`. Add one `.sft-planet--<feature>` class per row of the section 8 table, setting `--p1` and `--p2`.
5. `.sft-orbit`: 3px padding, round, `conic-gradient(var(--planet-teal), var(--planet-blue), var(--planet-pink), var(--planet-teal))`. Its image is 80px, round, with a 3px surface-color border.
6. Add hover, `:focus-visible`, disabled, and forced-colors states from section 5 to buttons and chips.
7. Check: every state is readable in both schemes.

#### S1.18 Step 5: Build the page grid

1. Create `views/default/spiritual_family_theme/css/shell.css` and load it after `components.css`.
2. Override `views/default/page/layouts/default.php`. Wrap the layout in `.sft-shell`, and add `.sft-shell--rail` only when the page has sidebar content.
3. `.sft-shell`: grid, `gap: var(--gap)`, one `minmax(0, 1fr)` column.
4. From `48rem`: columns `var(--icon-rail-width) minmax(0, 1fr)`; the rail sits below the content in column 2.
5. From `70rem`: columns `var(--sidebar-width) minmax(0, 1fr)`; `.sft-shell--rail` adds a third column of `var(--rail-width)`.
6. Leave out the left navigation column on the front page and for logged-out visitors.
7. Check: 390px, 820px, and 1280px widths show one, two, and three columns, with no sideways page scroll.

#### S1.18 Step 6: Build the head, header, and footer

1. Override `views/default/page/elements/head.php`. Keep all existing output. Add links for the three favicons, the touch icon, and the two home screen icons, then `og:image` and `twitter:image` tags pointing to `social-share.png`.
2. Override `views/default/page/elements/header.php`. Output in this order: drawer button (phones only), logo and site name, `Profile`, `Connections`, search, avatar and name, more menu, `Settings`, scheme toggle.
3. For visitors, replace the member items with `Log in` and, when registration is on, `Join`.
4. In `shell.css`, make the header sticky at the top, `--header-height` tall, with a surface background and a bottom hairline.
5. Override `views/default/page/elements/footer.php`. Keep the existing footer menu, then add the brand signature from section 9.
6. Check: the logo, favicon, and signature show; the page source has one `og:image` tag; keyboard focus follows the visual order.

#### S1.18 Step 7: Build the left navigation

1. Create `views/default/spiritual_family_theme/shell/nav.php`. Return nothing for visitors.
2. Output one `<nav id="sft-nav" popover>` with a translated `aria-label`. Point the header's drawer button at it with `popovertarget="sft-nav"`.
3. Add the four parts from section 7 in order. Use `elgg_is_active_plugin()` to skip links for inactive plugins, and `elgg_generate_url()` with route names confirmed in each plugin's `elgg-plugin.php`.
4. Give each feature link a `.sft-planet` with `aria-hidden="true"` and a `.sft-nav__label`.
5. Mark the current link with `aria-current="page"`, the active gradient, primary text, and a 3px right bar.
6. Add the `<<` button with `aria-expanded` and `aria-controls="sft-nav"`. Show it only from `70rem`.
7. In `shell.css`, from `48rem`, set `#sft-nav` to `display: block`, `position: sticky`, and `inset: auto`, then `inset-block-start: var(--header-height)`. Clear the browser's default popover border and margin.
8. Hide labels visually, never with `display: none`, on tablets and when `.sft-shell` has `data-collapsed="true"`. That attribute also sets `--sidebar-width: 4.5rem`.
9. Render the view from `page/layouts/default.php` as the first item in `.sft-shell`.
10. Check: the drawer opens and closes with the button and Escape at 390px, the icon rail shows at 820px, and all labels show at 1280px.

#### S1.18 Step 8: Build the rail, tabs, and widgets

1. Override `views/default/page/elements/sidebar.php`. Keep all existing sidebar content and wrap it in `.sft-rail`. From `70rem`, make it sticky using the rules in section 7.
2. Override `views/default/navigation/tabs.php`. Keep Elgg's tab data and links. Add `.sft-tabs` to the list and `aria-current="page"` to the selected link.
3. In `shell.css`, make tabs scroll sideways with an edge fade on phones and wrap from `48rem`.
4. Draw the 3px underline with `::before` and the 8px orbit dot with `::after`, using the anchor rules in section 7. Add the static `border-block-end` fallback from section 11.
5. Override `views/default/object/widget.php`. Keep its menu, controls, IDs, and data attributes. Add `.sft-card` to the outer element and `.sft-widget__label` to the title.
6. Check: tabs work by keyboard, widgets can still be dragged and edited, and the static underline shows in a browser without anchor positioning.

#### S1.18 Step 9: Build the Thewire composer

1. Override `views/default/forms/thewire/add.php`. Keep every field, the character counter, and reply handling.
2. Place a row directly below the input: `Photo` and `Video` chips on the left, the `Post` button on the right.
3. Link the chips to the Tidypics and Videos add pages, using route names confirmed in those plugins. Skip a chip when its plugin is inactive or the member cannot add that content.
4. Check: a new post and a reply both save, and both chips open the correct page.

#### S1.18 Step 10: Add interactions and remove the old style

1. In `views/default/spiritual_family_theme/theme.mjs`, save the collapsed state in `localStorage`, then update `data-collapsed` and `aria-expanded`.
2. Connect the scheme toggle to Elgg's own setting, after confirming the endpoint in the installed core source. Hide the toggle when the administrator has turned off user choice.
3. Reveal cards once with `IntersectionObserver`. The script adds the hidden starting state, so cards stay visible without JavaScript.
4. In `theme.css`, delete the old fonts, dark indigo tokens, starfield, constellation threads, and amber glows. Keep front page rules until S1.19 replaces them.
5. In `marker.php`, replace the constellation dot with the orbit dot.
6. Check: `theme.css` contains no `Fraunces`, `Karla`, or `IBM Plex Mono`; the guard test suite passes; the log has no new errors; light, dark, reduced-motion, and keyboard-only use all work.

#### S1.19 Step 1: Build the shared hero

1. Read the header image code in the installed profile and groups plugins. Record how each stores and returns a cover.
2. Create `views/default/spiritual_family_theme/css/profile.css` and load it after `shell.css`.
3. Create `views/default/spiritual_family_theme/profile/hero.php`. Accept `entity`, `type` (`user` or `group`), `actions`, and `tabs`. Return nothing when `entity` is missing.
4. Output in order: cover, edit buttons, avatar, identity row, primary action, tabs. Use the entity's cover when it has one, otherwise `hero.webp`.
5. Show the edit buttons only when `$entity->canEdit()` is true.
6. In `profile.css`, set the cover height, avatar size, and overlap from section 7. Add `.sft-profile--group` with a 16px avatar radius.
7. Check: the hero renders for a user and a group, with and without a cover, at 390px and 1280px.

#### S1.19 Step 2: Build the user profile

1. Override `views/default/resources/profile/view.php` and `views/default/profile/wrapper.php`. Keep the existing access checks, profile fields, and widgets.
2. Render the hero with `type` set to `user`. Pass the tabs from section 7, skipping inactive plugins.
3. Below it, add `.sft-lower`: one column on phones, `minmax(0, 68fr) minmax(0, 32fr)` from `48rem`.
4. Create `views/default/spiritual_family_theme/profile/more-members.php`. List five newest members, leaving out the profile owner and the viewer. Show the `+` button only when the viewer can send a friend request.
5. Check: your own profile shows `Edit Profile`, another member's shows `Add Friend`, and a visitor sees neither.

#### S1.19 Step 3: Build the group profile

1. Override `views/default/groups/profile/layout.php` and `summary.php`. Keep the existing access checks and group modules.
2. Render the hero with `type` set to `group`. Pass the visibility badge, member count, creation date, and existing join, leave, or manage action.
3. Add the group tabs from section 7, skipping tools the group has turned off. Reuse `.sft-lower`.
4. Override `views/default/groups/sidebar/members.php` as a card in the "More members" row layout.
5. Look for a related groups feature in the installed `group_tools` plugin. If it exists, create `views/default/spiritual_family_theme/groups/related.php` from its data. If not, leave the card out and record that in the commit body.
6. Check: an owner, a member, a non-member, and a visitor each see the correct action, and a closed group shows no private content.

#### S1.19 Step 4: Build the Activity parts

1. Create `views/default/spiritual_family_theme/css/activity.css` and load it after `profile.css`.
2. Create `views/default/spiritual_family_theme/river/stories.php`. Output a scroll-snap list: "Add Photo" first, then the 12 newest members in `.sft-orbit` rings. Skip "Add Photo" when the viewer cannot add photos.
3. Add previous and next buttons with translated labels. Move the strip with `scrollBy()` in `theme.mjs`, and hide the buttons without JavaScript.
4. Create `views/default/spiritual_family_theme/river/composer.php`. Show the avatar and title, then render the original form with `elgg_view_form('thewire/add')`. Return nothing for visitors.
5. Create `views/default/spiritual_family_theme/river/right-rail.php` with the four cards from section 7, in order. Skip an empty card or an inactive plugin.
6. Override `views/default/object/thewire/summary.php` and `full.php`. Add the post card classes, and keep the menus, replies, and likes.
7. Check: each part renders alone without errors, and the strip scrolls by touch, button, and keyboard.

#### S1.19 Step 5: Build the Activity page

1. Override `views/default/resources/activity/all.php`. Keep its filter and river list.
2. Put the stories strip and composer above the list. Pass the right rail as the page's sidebar content.
3. Center the main column with a 720px maximum width. Limit post media to 24rem high.
4. Check: the page matches section 7 at 390px, 820px, and 1280px, and the friends, group, and owner activity pages still work.

#### S1.19 Step 6: Build the top of the home page

1. Create `views/default/spiritual_family_theme/css/front.css` and load it after `activity.css`.
2. Rewrite `views/default/spiritual_family_theme/front/hero.php`. Use `<picture>` with AVIF, WebP, then JPG, plus `width="1440"`, `height="960"`, alt text, and `fetchpriority="high"`.
3. From `48rem`, place the headline at lower right over a dark scrim and anchor the image with `object-position: left top`. On phones, place the headline below the image.
4. Move the existing visitor registration and login forms into a card directly after the hero. Keep their logic unchanged.
5. Create `front/galaxy.php`. Load up to 12 Tidypics images with public access only. Return nothing when there are none.
6. Tilt the plane with `perspective: 60rem` on the wrapper and `rotateX(42deg) scale(1.1)` on the four-column grid. Use two columns on phones. Fade the bottom with `mask-image`.
7. Create `front/steps.php` with four cards: Join, Share, Gather, Give.
8. Check: "GOD's WILL" in the hero image is fully visible at 1280px, and a private photo never appears to a visitor.

#### S1.19 Step 7: Build the rest of the home page

1. Create `front/features.php`: one wide card for the latest blog, then the latest page, question, and video. Skip a card with no content.
2. Create `front/gather.php`: a wide image with the next event and one active campaign overlapping it. On phones, stack the cards below the image.
3. Create `front/voices.php`: the four latest Thewire posts with public access only, as speech bubbles with avatar and name.
4. Create `front/cta.php`: a night-sky window with one button. Visitors see `Join`; members see `Share something`, linked to the Activity page.
5. Rewrite `front/newsletter.php`: the plugin's own subscription form over a giant "Spiritual Family" wordmark with `aria-hidden="true"`.
6. Update `views/default/resources/index.php` to render the nine sections in the order from section 7.
7. Delete `featured_blogs.php`, `latest_pages.php`, `upcoming_events.php`, and `teasers.php`, after confirming nothing else uses them. Delete their old rules from `theme.css`.
8. Check: the page works for a visitor, for a member, and on a site with no content, and the newsletter form still subscribes an address.

#### S1.19 Step 8: Style the 12 features

1. Create `views/default/spiritual_family_theme/css/features.css` and load it last.
2. For each row of the section 8 table, find the installed plugin's list item view. Record the 12 view names in the commit body.
3. In `ViewWrapper.php`, map each view name to `sft-feature sft-feature--<name>`. Keep the three existing mappings.
4. Write one `.sft-feature--<name>` block per feature, following its "Card idea". Do one feature at a time.
5. Create `views/default/spiritual_family_theme/components/empty.php`. Accept `feature`, `message`, and an optional `action`. Show it on each empty feature list.
6. Show campaign progress as a bar and as written text, so color is never the only signal.
7. Check: all 12 list pages return HTTP 200 and show the correct card, and an empty list shows its empty state.

#### S1.19 Step 9: Run the final check

1. Open the home, Activity, user, and group pages, plus the 12 feature lists, at 390px, 820px, and 1280px.
2. Repeat in the light and dark schemes, with reduced motion, and with the keyboard only.
3. Turn JavaScript off and confirm that all content is still visible.
4. Confirm that text contrast is at least 4.5:1 in both schemes.
5. Check: the guard test suite passes, the log has no new errors, and `git --no-pager status --porcelain` lists no changed core or plugin files.
