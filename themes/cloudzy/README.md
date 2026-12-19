# Cloudzy for PNLCS

A clean, Lagom-style client area for [PNLCS](https://pnlcs.com) 1.37+, built by GVPS. Sidebar or topbar navigation, an optional dual context column, one design-token system, and light/dark schemes — every colour, font, radius and shadow generated from your brand by the companion **Cloudzy Studio** addon.

Version 1.2.1 · Requires PNLCS `>=1.37 <2`.

## What it changes

- **Client area**: the portal shell (sidebar or topbar, left/right, collapsible rail, comfortable/compact density, condensed rhythm, boxed content) is replaced; every PNLCS form, route and guard keeps working.
- **Public site**: the homepage, legal and auth pages are restyled through the 56 theme tokens plus `website.css` — including the homepage sections PNLCS's own builder manages. With Cloudzy Studio, known native sections can be edited in the freeform canvas while commerce widgets use live PNLCS products, domain pricing and Docker apps.
- **Everything else** (admin area, order process internals) is untouched.
- The theme is complete on its own: with the addon absent it falls back to the shipped **Clearwater** light look and a dark palette. Cloudzy Studio adds the Style Builder, homepage editor, brand fields and the style library.

## Install

1. Upload the `cloudzy` folder into `themes/` on the PNLCS server (zip upload on Setup → Appearance → Themes works too).
2. Activate **Cloudzy** on Setup → Appearance.
3. Recommended: install **Cloudzy Studio** (same repo) for the Style Builder and the homepage builder.
4. After replacing an older Cloudzy build, run (as the web user):

```bash
php artisan view:clear && php artisan optimize
```

## Customize

Open **Cloudzy Studio** (`/admin/cloudzy`):

- **Style** — Quick tab (style preset, brand colours, fonts, radius base, shadow feel) generates the whole palette; the Variables tab fine-tunes any of the 56 tokens per scheme; the preview panel shows real client pages with desktop/mobile and light/dark toggles; dark-mode switch for the client area.
- **Website** — a live drag-and-drop canvas homepage builder: drag widgets onto the page, reorder sections and columns, resize the 12-column grid, edit text in place, with a structure tree, inspector, undo/redo and draft autosave. With no saved page the theme still uses PNLCS homepage sections.
- **Brand** — Studio identity (name, mark, tagline, logo) plus PNLCS white-label fields, site logo and favicon.
- **Theme** — activate, upload, download or delete installed themes.
- **Library** — save/apply/export/import styles, full config export/import, diagnostics, reset.

While Cloudzy and Cloudzy Studio are both active, Studio fully replaces Setup → Appearance: the core Appearance routes and admin links are handed to Studio. Switching to another theme or deactivating Studio restores the untouched PNLCS Appearance editor.

## Website form widgets

- **Contact form** posts to PNLCS's named `client.contact.submit` route. It submits the name, email, visible department, subject and message as a CSRF-protected POST; PNLCS applies its validation, honeypot and configured contact reCAPTCHA checks, then returns validation or success feedback.
- **Newsletter** is disabled until the host explicitly configures `services.cloudzy_newsletter_endpoint`. It accepts a same-origin path/URL or an HTTPS URL, then posts `email` and the required `consent=1` checkbox directly to that endpoint. An absent or rejected endpoint displays a setup notice instead of pretending to subscribe. Configure the key through the host's Laravel configuration; this theme does not create or assume a subscriber backend.

## Client layouts

| Setting | Values | Behaviour |
|---|---|---|
| Navigation | Sidebar · Topbar | A persistent column, or a horizontal navbar with dropdowns |
| Side | Left · Right | Which side the sidebar sits on |
| Sidebar mode | Full · Rail · Collapsed · Dual | Full hides rail controls; Rail is visitor-collapsible; Collapsed starts on the rail; Dual adds a contextual section column |
| Density | Comfortable · Compact | Column widths and nav sizing |
| Condensed | On · Off | Tighter vertical rhythm overall |
| Sticky | Always on | Keeps the sidebar in view while scrolling |
| Footer | Standard · Minimal | Full footer links or a slim bar |
| Boxed | On · Off | Caps the content column width |

Settings are global rather than per-page. Dual mode intentionally adds a second contextual navigation column; other sidebar modes keep a single primary navigation column.

## Files

```
theme.json                     manifest + the 56 default tokens (Clearwater, light)
assets/css/theme.css           client-area stylesheet (aliases → shell → skin → dark)
assets/css/website.css         public homepage skin (incl. freeform page)
assets/js/theme.js             rail, drawer, dropdowns, dark toggle, submit guard
assets/js/hero-globe.js        public homepage hero Three.js globe
views/welcome.blade.php        homepage override (Studio page or PNLCS sections)
views/page/*                   freeform page document + widget renderers (incl. edit mode)
views/client/layouts/**        portal layout + sidebar/navbar/topbar/page-content
views/partials/seo-meta        SEO partial (per-page image from the studio)
views/sections/*               public homepage stylesheet override + the four Cloudzy sections
views/cloudzy-preview/*        Style Builder preview + Website canvas preview shells
```

## Compatibility

- PNLCS 1.37.x, PHP 8.4-class code (also parses on 8.3 for local linting).
- **SSL Nav Visibility**: supported out of the box — the sidebar and topbar navigation classes are part of the contract, and the addon ships selectors for both.
- `pnlcs_sidebar` style localStorage keys from other themes are not read.

## Troubleshooting

- **Everything looks unstyled after an update** — run `php artisan view:clear && php artisan optimize` as the web user.
- **The rail collapses on some pages and not others** — the choice is a visitor cookie applied before first paint; it is the same on every page by design.
- **Dark mode looks off** — with the Studio active, dark tokens come from the Style Builder's dark scheme; without it, the theme ships a fallback dark palette.

## Changelog

### 1.2.2 - 2026-12-19

- Use the active Cloudzy Studio `--cz-primary` and `--cz-primary-deep` palette for the client service hero, so its gradient matches the chosen theme coloring in light and dark schemes.
- Refresh theme asset cache-busting to 1.3.3.

### 1.2.1 - 2026-12-19

- Remove the core glow box-shadow and decorative circles from the client service hero.
- Refresh theme asset cache-busting to 1.3.2.

### 1.2.0 - 2026-12-19

- Restore readable hero and navigation anchors on the client service page (`.sv-hact` actions, `.sv-back`, `.sv-app` tiles): the generic `.cz-client a` link colour was overriding core `.sv-b-glass`, `.sv-b-solid`, `.sv-back` and `.sv-app` styles, putting light link blue on the hero gradient; scoped compound selectors keep glass actions white and the rest on their core token colours in both light and dark schemes.
- Match the service-page controls to the theme button family: panel power/refresh/password controls, Back to server, Connect, Change plan / add-ons, Renew now and the auto-renew toggle share consistent sizing, radius and readable light/dark states, with `!important` overrides where PNLCS core pins `.btn`, `.btn-default`, `.btn-danger`, `.btn-sm` and `.btn-xs` styles.
- Refresh theme asset cache-busting to 1.3.1.

### 1.1.9 - 2026-12-18

- Display saved product group headlines and taglines beneath their group names on the client store, leaving the native plan cards and order links intact.
- Keep the client header actions within narrow phone screens.

### 1.1.8 - 2026-12-18

- Keep visually hidden native controls upgraded by a component at their 1px footprint even when they carry `.form-control`. This stops the Linode OS source select on `/client/store/configure/:id` from expanding to the form width and horizontally overflowing the page, including with older Linode module builds.
- Restore dark-mode contrast on client pages where PNLCS core's legacy `!important` aliases pinned headings, form labels and primary buttons to light hex values, and tokenize the configure summary total and active context links. Refresh theme asset cache-busting to 1.2.9.

### 1.1.7 - 2026-12-18

- Make the Cloudzy Studio website preview color-scheme aware: the canvas background follows the active Cloudzy surface token instead of fixed white, with dark-aware editor placeholders, selection outlines, form fields and feedback states.
- Use the readable link token for accent-colored text on cards so dark mode does not place dark blue text on dark card surfaces.
- Refresh theme asset cache-busting to 1.2.8.

### 1.1.6 — 2026-12-18

- Render the Cloudzy Studio storefront, imported native homepage sections and live commerce widgets with responsive product, domain pricing and Docker app layouts.
- Preserve the existing domain-search form contract and use configured PNLCS catalogue values instead of hardcoded prices.
- Refresh theme asset cache-busting to 1.2.7.

### 1.1.5 — 2026-12-17

- Support the Style Builder's live navigation switch: the preview shell branch accepts a `?nav=` override, and the preview rail starts collapsed for the Collapsed-by-default mode.
- Remove the unreachable sticky-off CSS branch (sticky is always on) and hide footer link separators in the minimal footer.
- Restore the Three.js hero globe on the PNLCS-sections homepage: the welcome override now loads the core hero animation again.
- Use one accessible plus/minus FAQ accordion instead of the duplicate core chevron and theme marker.
- Refresh the theme asset cache-busting version to 1.2.6.

### 1.1.4 — 2026-12-17

- Keep the canvas editor chrome (widget/section bars, drop zones) out of the typography presets, so Text size and other overrides never resize the editor controls.
- Refresh the theme asset cache-busting version to 1.2.4.

### 1.1.3 — 2026-12-17

- Add the button-size override (`--czw-el-btn-fs`): the Studio Button size preset scales `.czw-btn` typography and, through em-based padding, the whole control. Text size still affects content text only.
- Refresh the theme asset cache-busting version to 1.2.3.

### 1.1.2 — 2026-12-17

- Text size presets scale content text only: `.czw-btn` buttons keep their own typography instead of inheriting the widget's S/M/L/XL size.
- Refresh the theme asset cache-busting version to 1.2.2.

### 1.1.1 — 2026-12-17

- Align the default CTA widget variant with the registered `plain` option.
- Restrict live Style preview messages to the same-origin parent window.

### 1.1.0 — 2026-12-15

- Website builder becomes a live drag-and-drop canvas: edit-mode page document/widget renderers (`data-cz-*` hooks, contenteditable fields, drop zones, resizers), 12-column spans, section anchor/class support, and a session-bound draft preview shell (`cloudzy-preview/website`).
- Brand fallback: when Studio logo/name are empty, the client sidebar/navbar use the PNLCS site logo and white-label company name, so one brand works in the admin bar, emails and the setup checklist.
- Fix flaky public nav dropdowns (Domains / Hosting / Servers): an invisible hover bridge covers the gap between trigger and card, hover-intent timers absorb pointer jitter, and a theme-owned controller adds touch/click toggling, outside-click and Escape. The nav script now initialises on DOMContentLoaded because the styles partial renders in `<head>`.
- Fix the freeform domain-search widget: it posted to `/client/domain/search` (404) with no TLD field; it now submits `domain` + `tld` to `/client/domain-search`, matching the working PNLCS domain-search page. The TLD select lists ALL enabled pricing extensions via `Catalog::tlds()` (the homepage controller only passes a capped popular set), with a passed-collection then static fallback when the addon is absent.
- Fix the dark-mode toggle being invisible on the light public nav: core's inline white icon color is overridden with the theme token (`!important`), which stays correct in both schemes.
- Hosting/Servers mega menus are data-driven from the operator's real product groups/products (via CloudzyStudio `Catalog`), deep-link to each product's store configure page, and the Hosting promo is editable in Studio → Brand. The mega menu is redesigned as icon product cards; without the addon it falls back to the core links and promo.
- Restore the topbar account/auth actions in the default sidebar navigation layout: an `@if(! $isSidebarLayout)` gate had hidden the avatar menu (My Profile / Add Funds / Sign Out) and the Login / Get Started buttons whenever the sidebar layout was active. The block now renders in both layouts, with topbar-scoped dropdown positioning and styling.
- Fix nav link contrast on the always-dark sidebar/navbar island in both light and dark schemes: the active/hover accent is now a lightened WCAG-AA brand tint instead of the dim light-surface blue, so Services and other active/hovered items stay clearly readable.
- Fix the two-column aside layout on pages where PNLCS prints the side column as a sibling AFTER `.pn-aside-grid` (ticket create: the "Before You Submit" / "Estimated Response Times" cards stacked below the form). A scoped `:has()` rule lays `.pn-main` out as a two-column grid so the aside sits beside the main card; without `:has()` support the stacked core layout is kept.
- Fix unreadable text on the standalone auth pages (login/register/forgot/reset/2fa): core renders them light-only while Cloudzy's dark token flip made agreement/label text near-white on white cards. Auth component styles are now scoped to an `html[data-cz-auth="1"]` marker (set by Head only on standalone auth routes, so the homepage/portal are unaffected), given a branded aurora backdrop, and pinned to a consistent high-contrast light surface in both schemes.
- Pairs with Cloudzy Studio 1.4.2 (full Appearance takeover, Theme and Brand screens, canvas builder, SEO and revision tools).

### 1.0.2 — 2026-12-15

- Homepage override (`views/welcome.blade.php`) renders a Cloudzy Studio freeform page when one is saved; otherwise keeps the PNLCS HomepageSection loop.
- Page widget styles in `website.css` (grids, hero, CTA, domain search, plans).
- Pairs with Cloudzy Studio 1.0.2 (Appearance takeover + Website builder).

### 1.0.1 — 2026-12-15

- Restore the PNLCS 1.37 client component layer (`.pn-stat-grid`, `.pn-welcome`, two-column panels, empty states, quick actions) that the rebuilt shell layout no longer prints inline. It now ships as `assets/css/pnlcs-base.css`, loaded before `theme.css`, so every core client page keeps its structure and the Cloudzy tokens re-skin it. Fixes overlapping dashboard stat cards and a clipped welcome banner.
- Breadcrumbs use the translated page title instead of the raw route name (`Ssl Index` → `SSL Certificates`, `Services Index` → `My Products & Services`), and no longer double-encode an ampersand.
- Style Builder preview: a clean preview-only breadcrumb and no horizontal scrollbar in the preview iframe.

### 1.0.0 — 2026-12-14
- Initial 1.0.0 release: clean Lagom-style client area with one navigation layout (sidebar or topbar, left/right, collapsible rail, comfortable/compact density, condensed rhythm, standard/minimal footer, boxed content), light and dark schemes.
- New design engine in Cloudzy Studio generates all 56 tokens for light and dark from brand inputs; live preview with real client pages.
- Public homepage restyled via `website.css` over PNLCS's own homepage sections; four new section types.
- Settings storage flattened into PNLCS's `addon_settings`; earlier saved Looks migrate on upgrade.
