# Cloudzy for PNLCS

A clean, Lagom-style client area for [PNLCS](https://pnlcs.com) 1.37+, built by GVPS. Sidebar or topbar navigation, an optional dual context column, one design-token system, and light/dark schemes — every colour, font, radius and shadow generated from your brand by the companion **Cloudzy Studio** addon.

Version 1.2.1 · Targets PNLCS 1.40.x and PHP 8.4+ · Requires PNLCS `>=1.37 <2`.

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
- **Pages** — publish individual overrides for `/about`, `/ssl`, `/guides/mail-setup` and every `/legal/<slug>` document (one Studio document replaces a legal text in every language). Restore the original PNLCS page at any time. The default mail guide derives server names from the configured site URL.
- **Email templates** — staff with email template permissions can edit PNLCS wording by language and preview changes using sample values.
- **Brand** — Studio identity (name, mark, tagline, logo) plus PNLCS white-label fields, site logo and favicon.
- **Theme** — activate, upload, download or delete installed themes.
- **Library** — save/apply/export/import styles, full config export/import, diagnostics, reset.

While Cloudzy and Cloudzy Studio are both active, Studio fully replaces Setup → Appearance: the core Appearance routes and admin links are handed to Studio. Switching to another theme or deactivating Studio restores the untouched PNLCS Appearance editor.

## Website form widgets

- **Contact form** posts to PNLCS's named `client.contact.submit` route. It submits the name, email, visible department, subject and message as a CSRF-protected POST; PNLCS applies its validation, honeypot, configured contact reCAPTCHA checks and (PNLCS 1.40+) the contact-form minimum-time guard, then returns validation or success feedback. The widget includes `client.partials.form-spam-guard` when PNLCS ships it, so the encrypted `form_opened` stamp accompanies every submission; on 1.37–1.39 it renders the plain `website_url` honeypot instead.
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
assets/css/fonts.css           self-hosted Inter @font-face rules
assets/fonts/inter/            Inter variable font subsets (SIL OFL 1.1)
assets/js/theme.js             rail, drawer, dropdowns, dark toggle, submit guard
assets/js/hero-globe.js        public homepage hero Three.js globe
views/welcome.blade.php        homepage override (Studio page or PNLCS sections)
views/page/*                   freeform page document + widget renderers (incl. edit mode)
views/pages/*                  Studio page overrides for About, SSL and the mail setup guide
views/legal/document.blade.php per-document legal override (falls back to the core view)
views/client/layouts/**        portal layout + sidebar/navbar/topbar/page-content
views/partials/seo-meta        SEO partial (per-page image from the studio)
views/sections/*               public homepage stylesheet override + the four Cloudzy sections
views/emails/custom.blade.php  branded frame for custom email template bodies
views/cloudzy-preview/*        Style Builder preview + Website canvas preview shells
```

## Compatibility

- Targets PNLCS 1.40.x (1.40.0 reviewed) and PHP 8.4+; the theme manifest supports PNLCS `>=1.37 <2`, including 1.40.0 compatibility. The code also parses on PHP 8.3 for local linting.
- **Cloudzy Studio**: the theme works without the addon using its shipped Clearwater palette; Cloudzy Studio requires the Cloudzy theme for live previews (Studio editing works when the theme is inactive and explains when its preview is unavailable).
- **SSL Nav Visibility**: supported out of the box — the sidebar and topbar navigation classes are part of the contract, and the addon ships selectors for both.
- `pnlcs_sidebar` style localStorage keys from other themes are not read.

## Troubleshooting

- **Everything looks unstyled after an update** — run `php artisan view:clear && php artisan optimize` as the web user.
- **The rail collapses on some pages and not others** — the choice is a visitor cookie applied before first paint; it is the same on every page by design.
- **Dark mode looks off** — with the Studio active, dark tokens come from the Style Builder's dark scheme; without it, the theme ships a fallback dark palette.

## Changelog

### 1.2.1 - 2027-01-02

- Website builder text-size presets no longer override the independent button-size setting, in the canvas or on published pages.

### 1.2.0 - 2027-01-01

- **Hosting plans**: the hosting-plans widget on managed pages now self-loads the visible catalogue, so plans and VPS render on the About, SSL and mail setup pages and in previews.

### 1.1.0 - 2026-12-30

- **Illustration widget**: original layered SVG artwork in nineteen variants — the six launch scenes (animated banner, control panel, WordPress split, migration scene, support desk, studio banner) plus cloud servers, VPS rack, SSL shield, domain globe, database, security scan, CDN, backup, monitoring, team, rocket, mail and checkout — drawn from the active theme tokens, CSS-animated and disabled under `prefers-reduced-motion`.
- **Public page overrides**: `views/pages/` for About, SSL and the mail setup guide — a published Cloudzy Studio page document renders in the legal layout; otherwise the untouched core view (with its dynamic `about`/`mail` data) is delegated to, so default text exists exactly once.
- **Branded custom emails**: `views/emails/custom.blade.php` wraps an operator's custom template body in the site's brand (validated Studio tokens, Studio/core logo fallback, escaped paragraphs repeating core's `emails/custom` operations exactly).
- Section background colours are palette-validated at render before they reach an inline style; new `website.css` artwork styles for the illustration widget.

### 1.0.3 - 2026-12-26

- PNLCS 1.40.0 compatibility: the contact-form widget includes `client.partials.form-spam-guard` (encrypted `form_opened` stamp and core honeypot) so messages are not dropped when the contact-form minimum time is enabled; 1.37–1.39 keep the `website_url` honeypot fallback.
- The hosting-plans widget shows a "from" starting price for 1.40.0 products priced by their configurable options instead of `$0.00`.
- Security: the registration page's Terms of Service / Privacy Policy links only render `http(s)` URLs; any other stored scheme renders as plain text. The theme no longer loads Alpine.js itself (its views use no Alpine directives; client pages still receive it through PNLCS's own Vite bundle), Remixicon and Three.js carry pinned versions with Subresource Integrity hashes, and the Inter font is self-hosted in `assets/fonts/inter/`.

### 1.0.2 - 2026-12-21

- Public homepage: the theme's `sections/styles` override is restored and now carries the shared navigation controller (button disclosures, hidden mobile panel, outside/pointer dismissal, Escape focus return) plus the cookie-persisted dark toggle.
- FAQ sections and the FAQ widget use native `<details>/<summary>`; `website.css` no longer hides answers and reveals them only with `.open`, so answers stay readable without JavaScript (including the canvas preview).
- Public CSS: button triggers and focus-visible rings replace the old span/`:focus-within` dropdown rules, the mobile panel is a scrollable full-height list under the sticky bar, media-text `media_side=right` actually reverses both columns, accent controls use dark ink for readable contrast, and the domain search shows a visible focus ring.
- Asset cache busting reads `asset_version` from `theme.json` in the public, client and auth views instead of hardcoding a version.

- Public navigation uses native mobile controls and supports keyboard dropdown navigation. FAQ items use native `<details>` in the canvas and work without JavaScript on the public page.
- The hero globe shows a static frame when reduced motion is preferred. Client rail and drawer controls have improved accessibility.
- Page SEO overrides fall back to site defaults. Legacy Markdown and media URLs use safer rendering and validation.
- Run `node --test themes/cloudzy/tests/*.test.cjs` from the repository root. In the monorepo, set `PNLCS_ROOT` to a PNLCS installation containing `vendor/autoload.php` or the rendered tests will be skipped. If PHP is outside `PATH`, set `PHP_BINARY` to the PHP executable.
- Keep theme asset query versions in public, client and preview views aligned with `theme.json`’s `asset_version` (currently `1.3.7`), independently of the release version.
- Accessibility: the public welcome page and the client shell now expose a skip-to-content link and a `<main id="main-content">` landmark; the client wrapper `div.pn-main` became `<main class="pn-main" id="main-content">`.
- Accessibility: client navigation marks every active item with `aria-current="page"`; navbar/topbar dropdown triggers pair `aria-controls` with panel ids, and the public dark toggle renders its initial `aria-pressed` from the theme cookie.
- Accessibility: client dropdowns dismissed by Escape or a second click stay suppressed against `:hover`/`:focus-within` until the pointer leaves, and Escape returns focus to the dismissed trigger.
- Accessibility: client nav/topbar/context links gained solid `:focus-visible` outlines, and the reduced-motion block now covers the client drawer, dropdowns and context column transitions.

### 1.0.1 - 2026-12-19

- Website builder canvas: Cloudzy renders saved Studio freeform pages (edit-mode page document/widget renderers with `data-cz-*` hooks, contenteditable fields, drop zones, resizers, 12-column spans and section anchor/class support) and otherwise keeps the PNLCS HomepageSection loop; page widget styles ship in `website.css`. The homepage override restores the Three.js hero globe and uses one accessible plus/minus FAQ accordion.
- Restore the PNLCS 1.37 client component layer (`.pn-stat-grid`, `.pn-welcome`, two-column panels, empty states, quick actions) as `assets/css/pnlcs-base.css`, loaded before `theme.css`; translated breadcrumbs; clean Style Builder preview chrome; the two-column aside layout sits beside forms where PNLCS prints the side column as a sibling after `.pn-aside-grid` (scoped `:has()`).
- Navigation and header: data-driven public Hosting/Servers mega menus from real product groups and products with store configure deep links and an editable promo card; robust dropdowns (hover bridge and intent timers, touch/click toggle, outside-click, Escape, DOMContentLoaded init); visible dark-mode toggle on the light public nav; topbar account/auth actions restored in the sidebar layout; readable nav link contrast on the dark nav island; header actions fit narrow phones.
- Storefront and commerce: responsive Cloudzy Studio storefront, imported native sections and live product/domain-pricing/Docker widgets using configured PNLCS catalogue values; product group headlines and taglines shown on the client store; freeform domain search submits `domain` + `tld` to `/client/domain-search` with the full TLD list.
- Service page styling: use the active Cloudzy Studio `--cz-primary` / `--cz-primary-deep` palette for the client service hero, remove the core glow/shadow and decorative circles, restore readable hero/navigation anchors, and match panel controls to the theme button family across light and dark schemes.
- Safeguards and contrast: keep visually hidden native controls upgraded by a component at a 1px footprint (including `.form-control`) to stop the Linode OS select overflowing `/client/store/configure/:id`; restore dark-mode contrast where PNLCS core's legacy `!important` aliases pinned light hex colours; use the readable link token for accent text on cards; scope Cloudzy auth styles to `data-cz-auth` with a branded aurora backdrop and a high-contrast light surface; keep canvas editor chrome out of typography presets and honor the Studio Light/Dark preview scheme.
- Brand fallback: when Studio logo/name are empty, the client sidebar/navbar use the PNLCS site logo and white-label company name; widget typography keeps `.czw-btn` sizing separate from content Text size and supports the button-size override.

### 1.0.0 — 2026-12-14
- Initial 1.0.0 release: clean Lagom-style client area with one navigation layout (sidebar or topbar, left/right, collapsible rail, comfortable/compact density, condensed rhythm, standard/minimal footer, boxed content), light and dark schemes.
- New design engine in Cloudzy Studio generates all 56 tokens for light and dark from brand inputs; live preview with real client pages.
- Public homepage restyled via `website.css` over PNLCS's own homepage sections; four new section types.
- Settings storage flattened into PNLCS's `addon_settings`; earlier saved Looks migrate on upgrade.
