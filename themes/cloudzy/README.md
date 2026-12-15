# Cloudzy for PNLCS

A clean, Lagom-style client area for [PNLCS](https://pnlcs.com) 1.37+, built by GVPS. One navigation layout, one design-token system, light and dark — every colour, font, radius and shadow generated from your brand by the companion **Cloudzy Studio** addon.

Version 1.0.2 · Requires PNLCS `>=1.37 <2`.

## What it changes

- **Client area**: the portal shell (sidebar or topbar, left/right, collapsible rail, comfortable/compact density, condensed rhythm, boxed content) is replaced; every PNLCS form, route and guard keeps working.
- **Public site**: the homepage, legal and auth pages are restyled through the 56 theme tokens plus `website.css` — including the homepage sections PNLCS's own builder manages.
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

- **Style** — Quick tab (style preset, brand colours, fonts, radius base, shadow feel) generates the whole palette; the Variables tab fine-tunes any of the 56 tokens per scheme; the preview panel shows real client pages with desktop/mobile and light/dark toggles.
- **Website** — freeform homepage builder (sections, columns, widgets). With no saved page the theme still uses PNLCS homepage sections.
- **Brand** — brand name, mark, tagline and logo.
- **Library** — save/apply/export/import styles, full config export/import, diagnostics, reset.

While Cloudzy and Cloudzy Studio are both active, Setup → Appearance keeps Themes and White-label; Colors, Homepage Builder and Dark Mode are edited in Studio instead.

## Client layouts

| Setting | Values | Behaviour |
|---|---|---|
| Navigation | Sidebar · Topbar | A persistent column, or a horizontal navbar with dropdowns |
| Side | Left · Right | Which side the sidebar sits on |
| Rail | On · Off | Let visitors collapse the sidebar to an 84 px rail (remembered per visitor) |
| Density | Comfortable · Compact | Column widths and nav sizing |
| Condensed | On · Off | Tighter vertical rhythm overall |
| Footer | Standard · Minimal | Full footer links or a slim bar |

There is deliberately no per-page override and no second navigation column — one setting, no doubled sidebars.

## Files

```
theme.json                     manifest + the 56 default tokens (Clearwater, light)
assets/css/theme.css           client-area stylesheet (aliases → shell → skin → dark)
assets/css/website.css         public homepage skin (incl. freeform page)
assets/js/theme.js             rail, drawer, dropdowns, dark toggle, submit guard
views/welcome.blade.php        homepage override (Studio page or PNLCS sections)
views/page/*                   freeform page document + widget renderers
views/client/layouts/**        portal layout + sidebar/navbar/topbar/page-content
views/partials/seo-meta        SEO partial (per-page image from the studio)
views/sections/*               public homepage stylesheet override + the four Cloudzy sections
views/cloudzy-preview/*        the Style Builder's preview pages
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
