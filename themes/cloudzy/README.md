# Cloudzy for PNLCS

A bold, highly customizable theme for [PNLCS](https://pnlcs.com) 1.37+, built by GVPS. Cloudzy replaces the customer-facing look with the **Stratosphere** design language: layered atmosphere, contour linework, altitude ticks and a palette system that can be driven from the admin panel.

Version 1.0.3 · Requires PNLCS `>=1.37 <2` · Screenshot: `screenshot.svg`.

## Contents

- [What it changes](#what-it-changes)
- [Install](#install)
- [Customize](#customize)
- [Design presets](#design-presets)
- [Client layouts](#client-layouts)
- [Files](#files)
- [Fonts](#fonts)
- [Compatibility](#compatibility)
- [Troubleshooting](#troubleshooting)
- [Changelog](#changelog)

## What it changes

- The public site, legal/about pages and the customer portal are restyled through PNLCS's 56 theme tokens plus the theme stylesheet.
- The client layout is replaced by a Cloudzy shell with a sidebar that can be single, dual (primary + contextual) or a collapsible rail. All existing PNLCS forms, routes, guards and business logic are kept.
- The theme ships complete defaults. The companion **Cloudzy Studio** addon adds the admin screens for presets, per-token colors, per-page designs and structured sections.

## Install

1. Copy the `cloudzy` folder into `themes/` on the PNLCS server, or upload a ZIP containing `theme.json` on **Setup → Appearance → Themes**.
2. Activate **Cloudzy** on the same screen.
3. Optional but recommended: install **Cloudzy Studio** from the same repo to unlock palette editing, layout modes, page designs and the section editor.

A theme runs its own views on the server, so only a full administrator should upload one.

## Customize

Without the addon, Cloudzy uses the palette declared in `theme.json` and can still be edited through PNLCS's own **Color Presets** tab. With Cloudzy Studio installed:

- **Appearance**: pick a light Look and a dark Look, then override any of the 56 tokens with a color picker.
- **Layouts**: choose the client sidebar mode, density, width, sticky behavior, header/footer style and content width.
- **Brand**: set the client brand name, mark, tagline, sidebar logo, context image and context note.
- **Pages**: assign a Look, palette, layout and structured sections per page family, with draft/publish and revisions.
- **Looks**: save the current combination, apply it, or export/import it between installations.

Every value is validated with PNLCS-equivalent rules before it reaches the page.

## Design presets

| Look | Character |
|---|---|
| Cumulus | Light, airy: cloud white, ink navy, sky cyan, sunrise coral. |
| Stratos | Deep space navy, ion violet, electric cyan, aurora green. |
| Aurora | Expressive night sky: magenta, cyan and amber over violet. |
| Solar | Warm daylight: porcelain, ember orange, marigold and plum. |
| Mint Circuit | Fresh technical light: pale mint, forest ink, emerald and teal. |
| Editorial | Restrained monochrome with one signal red. |

## Client layouts

- **Single**: one navigation column, the familiar portal shape.
- **Dual**: global navigation plus a contextual column that follows the current section (for example Services → My services / Order a service).
- **Rail**: a slim collapsible sidebar. The visitor's collapsed state is remembered; **Single** and **Dual** always follow the Studio setting.

Below 1180px the contextual column folds away; below 1024px the sidebar becomes a drawer.

## Files

```
cloudzy/
├── theme.json
├── screenshot.svg
├── README.md
├── assets/
│   ├── css/theme.css
│   ├── js/theme.js
│   └── fonts/...
└── views/
    ├── client/layouts/
    │   ├── app.blade.php
    │   └── partials/{sidebar,context,topbar}.blade.php
    └── partials/seo-meta.blade.php
```

`app.blade.php` is based on the PNLCS 1.37 client layout, and `partials/seo-meta.blade.php` on its SEO partial. When PNLCS updates either view, re-check this copy: **Setup → Updates** lists overridden views that changed.

## Fonts

Bricolage Grotesque and Schibsted Grotesk are self-hosted under the SIL Open Font License. The license texts are in `assets/fonts/`. Other scripts fall back to the system UI font.

## Compatibility

- PNLCS `>=1.37 <2`, PHP 8.4.
- Cloudzy Studio is optional; the theme works alone.
- The theme does not modify PNLCS core files.

## Troubleshooting

- **Theme uploaded but not listed**: the ZIP must contain `theme.json` at its root or inside one top-level folder.
- **Colors did not change**: activate the theme, then check **Setup → Appearance → Color Presets**; a saved custom set wins over the theme's initial palette.
- **Sidebar looks wrong after a PNLCS update**: the client layout override may need refreshing against the new core view.

## Changelog

| Version | Date | Changes |
|---|---|---|
| 1.0.3 | 2026-12-14 | Single and dual now always follow the Studio page/global setting; the visitor cookie only remembers the collapsed rail, so an old `single`/`dual` cookie can no longer hide the dual context column. The sidebar currency and language menus open upward, cap their height and scroll instead of dropping below the viewport. |
| 1.0.2 | 2026-12-14 | Drawer state is reset on load and back/forward, so the first menu click always opens it; the desktop shell no longer offers an unusable hamburger. Sidebar collapse is stored in a cookie the server reads, so it survives navigation. The collapsed rail expands on hover or keyboard focus, keeping the user link, language/currency and dark toggle reachable. Dark mode now has its own palette instead of inheriting the light theme tokens, and the impersonation banner no longer covers the topbar. Brand text, logo and context image come from Cloudzy Studio. |
| 1.0.1 | 2026-12-13 | `theme.js` boots once even though the head hook and the layout both print it, so the collapse button and mobile drawer no longer toggle twice per click. |
| 1.0.0 | 2026-12-12 | First release: Stratosphere design, six Looks, client sidebar modes, public and portal styling, Cloudzy Studio integration. |
