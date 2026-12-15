# Cloudzy Studio (PNLCS addon)

The admin half of the **Cloudzy** theme for [PNLCS](https://pnlcs.com): a Style Builder that generates the whole design from brand inputs, a homepage builder, brand identity fields and a style library — modeled on the workflow of [Lagom's Style Builder](https://lagom.rsstudio.net/style-builder/).

Version 1.0.2 · Author GVPS · Runs inside PNLCS 1.37+ · Requires the Cloudzy theme for previewing (editing works regardless).

## Requirements

- PNLCS 1.37.x
- The **Cloudzy** theme for the live preview (editing works without it; the panel tells you when the theme is inactive)
- No database tables: everything lives in PNLCS's `addon_settings` table

## Install

1. Upload the `CloudzyStudio` folder into `modules/Addons/` and the `cloudzy` theme folder into `themes/`.
2. If an earlier Cloudzy Studio build was installed before, run `php artisan migrate --force` once as the web user — it flattens the old tables and carries your saved Looks and brand over.
3. Activate the addon on **Configuration → Add-ons**, then open **Cloudzy Studio** (`/admin/cloudzy`).

## Screens

- **Style** — the builder. Toolbar: navigation layout (Sidebar/Topbar), side, rail, density, condensed, sticky, footer, boxed. Quick panel: style preset + brand colours + fonts + radius base + shadow feel — the engine derives all 56 PNLCS tokens for light and dark. Variables panel: per-token exceptions per scheme with "modified" badges and per-token reset. Preview: real client pages (dashboard, services, invoice, store, sign-in) with desktop/mobile and light/dark toggles. Dark scheme lives here (PNLCS Appearance → Dark Mode is hidden while Cloudzy is active).
- **Website** — freeform homepage builder (sections → columns → widgets). Stored as one JSON row in `addon_settings`. An empty/reset document falls back to PNLCS's HomepageSection loop. The first open can seed from enabled PNLCS sections.
- **Brand** — name, mark, tagline, logo upload (PNG/JPG/WebP ≤ 2 MB, stored under `public/branding/cloudzy`).
- **Library** — saved styles (apply/export/import), full configuration export/import, diagnostics, and the reset switch (type `RESET`).

While the Cloudzy theme is the active theme, Setup → Appearance keeps **Themes** and **White-label** only; Colors, Homepage Builder and Dark Mode are handed to this Studio (those tabs are hidden and `#colors` / `#builder` / `#darkmode` open Style or Website).

## Storage and permissions

- All settings are JSON rows in core's `addon_settings` (encrypted at rest), keyed `cloudzy_studio.*`.
- Every screen runs behind `web + admin.auth + admin.2fa + admin.permission:manage_settings` — the same guards as the admin area.

## Security notes

- Token values are validated against the same rule set PNLCS's `ThemeService::isValidTokenValue()` uses before anything is printed into a style block; CSS injection has no path in.
- Logo uploads are name-randomised, extension-whitelisted and only served from the `branding/cloudzy` folder; stored paths are checked for traversal.
- The live preview pushes values with `postMessage` scoped to the same origin.

## Upgrade from an earlier build

The first read after the upgrade converts your old `appearance`, `layout` and `branding` settings: the old preset maps onto its closest new style, your brand colours become engine inputs, and any hand-edited token that still differs from the generated value is preserved as an override. `dual` becomes the sidebar layout, the old "collapsed" mode becomes the rail, and saved Looks reappear in the Library. The old `cloudzy_*` tables are dropped by the bundled migration.

## Files

```
Support/Style.php        the design engine (inputs → 56 tokens, both schemes)
Support/Palette.php      colour math (HSL, contrast)
Support/Page.php         freeform homepage document sanitiser
Support/Settings.php     schema-2 storage, legacy migration, view model
Support/Theme.php        the single doorway the theme reads
Support/Head.php         prints the resolved tokens + webfont link
Http/Controllers/*       Style, Website, Brand, Library, Asset
resources/views/admin/*  the four screens
assets/css/admin.css     the studio skin
assets/js/builder.js     Style Builder behaviour
assets/js/page-builder.js Website freeform builder
database/migrations/*    schema-2 flattening of the old tables
tests/                   unit tests over the engine, page sanitiser, branding
hooks.php                ClientAreaHeadOutput + Appearance takeover
```

## Compatibility

- **SSL Nav Visibility** keeps working with the rebuilt sidebar and the topbar layout (its stylesheet covers both).
- The theme works without the addon, and the addon works without the theme being active (preview disabled, editing enabled).

## Changelog

### 1.0.2 — 2026-12-15

- When Cloudzy is the active theme, hide PNLCS Appearance Colors, Homepage Builder and Dark Mode; redirect those hashes into Studio.
- Fix Style Builder colour pickers and show validation errors so saves are visible when they fail.
- Website tab is a freeform section/column/widget builder (`cloudzy_studio.page`); reset returns the homepage to PNLCS sections.

### 1.0.1 — 2026-12-15

- Make the asset-controller test portable on the official Alpine/musl runtime image, where PHP does not define the `GLOB_BRACE` constant; application routes and behaviour are unchanged.
- Align the asset cache-busting version and module version with the 1.0.1 release. Pairs with the Cloudzy theme 1.0.1 client-area fixes.

### 1.0.0 — 2026-12-14
- Initial 1.0.0 release: complete rebuild around the style engine and the Lagom-style workflow — Style Builder generating all 56 tokens for light and dark, live preview, Website tab, Brand screen, and Library with saved styles and export/import.
