# Cloudzy Studio (PNLCS addon)

The admin companion to the **Cloudzy** theme for [PNLCS](https://pnlcs.com): palette editing, client layout modes, per-page designs, structured page sections, saved Looks and export/import.

Version 1.0.2 · Author GVPS · Runs inside PNLCS 1.37+.

## Contents

- [Requirements](#requirements)
- [Install](#install)
- [Admin screens](#admin-screens)
- [Page editor](#page-editor)
- [Layout modes](#layout-modes)
- [Storage and permissions](#storage-and-permissions)
- [Export and import](#export-and-import)
- [Security](#security)
- [Files](#files)
- [Development](#development)
- [Compatibility](#compatibility)
- [Changelog](#changelog)

## Requirements

- PNLCS `>=1.37 <2` (the Cloudzy theme declares the same range).
- The **Cloudzy** theme active for the site-wide styling to appear. The Studio screens themselves still open without it.
- PHP 8.4, the version PNLCS runs.

## Install

Copy the `CloudzyStudio` folder into `modules/Addons/`, then activate **Cloudzy Studio** under **Extensions** (or Setup → Modules → Addons). The addon has no `pnlcs.json`: addons register themselves by their class.

Once active, **Cloudzy Studio** appears in the admin menu and at `/admin/cloudzy`. Its service provider adds routes, views and the database migration; run `php artisan migrate` if PNLCS has not already run it as part of its update routine.

## Admin screens

| Screen | What it does |
|---|---|
| Overview | Active look, layout, counts, a three-step setup wizard and compatibility checks. |
| Appearance | Separate light and dark palettes, six complete Looks, a picker for every color token, text fields for the rest, live preview and reset. |
| Brand | Brand name, mark, tagline, sidebar logo, context image and context note. Empty fields fall back to PNLCS's own values. |
| Layouts | Single, dual or collapsible client sidebar; density, width, sticky, header/footer and content width. |
| Pages | Page family list with status, design, section count and actions; the editor, preview and revisions. |
| Looks | Save the current combination, apply/export/delete one, or import one from JSON. |
| Tools | Full export/import, compatibility diagnostics and a confirmed reset. |

## Page editor

Pages are registered by **route name family**, never by URL, in `Support/Pages.php`. A setting on Services applies to the list and every service screen; Domains to the list and each domain.

- **Design**: choose a Look and an optional palette override. Empty inherits the global setting.
- **Layout override**: sidebar mode, density and content width for that page family.
- **Sections**: structured blocks from `Support/Blocks.php`, with enable/disable, reordering and per-block fields.
- **Status**: draft or published. Only published settings reach visitors.
- **SEO**: title, description and social image fields.
- **Revisions**: the last 20 payloads per page; restore one as a new draft.

Safety boundaries:

- Public marketing pages get the full block library.
- Transactional client pages (services, domains, billing, support, SSL, account) allow only promo, text and CTA blocks.
- Sign-in, checkout and legal pages are design/layout only. PNLCS owns their forms and content.

Blocks are schema-driven and print escaped plain text. Images are URLs, never uploads. There is no arbitrary HTML, PHP, Blade or script input.

## Layout modes

- **Single**: one navigation column.
- **Dual**: primary global navigation plus a contextual column for the current section.
- **Rail**: collapsible icon-first sidebar, with the visitor's state remembered.

The theme renders the shell; the addon stores the global default and per-page overrides. A visitor's own collapse choice is kept in a cookie the server reads, so it survives navigation and a full reload.

## Storage and permissions

- Global appearance, light/dark palettes, branding and layout: `addon_settings`, under the `cloudzy_studio` addon key (encrypted at rest by PNLCS).
- Uploaded logos and context images: `public/branding/cloudzy`, referenced by relative path.
- Page overrides: `cloudzy_page_settings`.
- Revisions: `cloudzy_page_revisions` (20 per page).
- Saved Looks: `cloudzy_looks`.
- Every admin route requires `admin.auth`, `admin.2fa` and the `manage_settings` permission. The asset route serves only whitelisted static CSS/JS.

## Export and import

**Tools → Export** writes one JSON file with appearance (light and dark palettes plus branding), layout, page overrides and Looks. Import validates the file, ignores unknown page keys, replaces pages by key and Looks by name. A single Look can also be exported/imported from the Looks screen.

## Security

- Token values pass a validator equivalent to PNLCS's own: one CSS value, at most 200 characters, no `;`, braces, angle brackets, backslashes, comments, `url()` or `expression()`, and no unclosed quote/bracket.
- Page keys, block types, layout values and preset names are whitelisted.
- Block text is escaped on render; URLs must be `http(s)`, site-relative or an anchor.
- CSRF on every mutation; settings writes are audited with the admin's id.
- Branding uploads accept only PNG, JPG or WebP up to 2 MB and are written only to `public/branding/cloudzy`; stored paths cannot point outside it.
- A failed import or save leaves the previous settings intact.

## Files

```
CloudzyStudio/
├── CloudzyStudioModule.php
├── CloudzyStudioServiceProvider.php
├── hooks.php
├── routes.php
├── phpunit.xml
├── Http/Controllers/...
├── Models/{CloudzyLook,CloudzyPageRevision,CloudzyPageSetting}.php
├── Support/{Blocks,Branding,Head,Pages,Settings,Tokens}.php
├── database/migrations/...
├── resources/views/{admin,frontend}/...
├── assets/{css,js}/...
└── tests/...
```

## Development

Inside a PNLCS install with its vendor directory:

```
cd modules/Addons/CloudzyStudio
../../../vendor/bin/phpunit -c phpunit.xml
```

The suite covers token validation, preset completeness, the page registry, block normalization and URL restrictions. Database-backed screens are exercised manually in a PNLCS install.

## Compatibility

- Addon upgrades are handled by `upgrade($fromVersion)`; settings are versioned JSON and survive upgrades.
- If the addon is deactivated, the theme keeps its shipped defaults and the portal keeps working.
- The theme and addon are separate packages: either can be updated without the other, within the declared PNLCS range.

## Changelog

| Version | Date | Changes |
|---|---|---|
| 1.0.2 | 2026-12-14 | Added the Brand screen (name, mark, tagline, logo, context image/note) with safe uploads. Dark mode has its own palette under `html[data-theme="dark"]` instead of reusing light tokens. The head hook and theme layout share the visitor sidebar cookie. Export/import and Looks carry branding and the dark palette. |
| 1.0.1 | 2026-12-13 | Fixed the asset route (files live in `assets/css` and `assets/js`, so every Studio stylesheet and script was a 404 — the admin screens rendered unstyled and the page editor's buttons did nothing). The head hook now supplies `theme.css`/`theme.js` only to the standalone sign-in, sign-up, reset and invitation pages instead of duplicating them on the portal. The "Global settings readable" diagnostic could never fail and now can. The dashboard no longer offers structural blocks. |
| 1.0.0 | 2026-12-12 | First release: six Looks, 56-token editing, single/dual/rail sidebar, per-page design and sections, revisions, Looks library, export/import, diagnostics. |
