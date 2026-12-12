# GVPS Theme Settings (PNLCS addon)

The admin settings for the **GVPS client-area theme** (`themes/gvps`): navigation layout, default appearance, accent color, density, fonts, logo and favicon. The addon stores the operator's choices and publishes them to the client area; the theme reads them and renders. No core file is edited.

Version 1.0.0 · Author GVPS · Updated 2026-12-12. There is no manifest: the addon registers itself through its class (`GvpsThemeSettingsModule`).

## Contents

- [Why an addon](#why-an-addon)
- [Requirements](#requirements)
- [Install](#install)
- [The settings contract](#the-settings-contract)
- [Settings](#settings)
- [How the values reach the page](#how-the-values-reach-the-page)
- [Admin page](#admin-page)
- [What it does not do](#what-it-does-not-do)
- [Compatibility](#compatibility)
- [Troubleshooting](#troubleshooting)
- [Version and changelog](#version-and-changelog)

## Why an addon

PNLCS has no built-in "theme settings" bridge: a theme cannot add admin screens or persist settings itself (see `docs/developer/modules.md`). The addon exists to be that bridge for the GVPS theme - it follows the standard addon shape (`AddonModuleInterface`, `config()`, `hooks.php`), stores values in the platform's `AddonSetting` store, and hands the values to the theme through one small, documented contract.

The theme stays working when the addon is not installed: it falls back to the same defaults the contract declares.

## Requirements

Runs inside a PNLCS install (target: 1.37.0) and uses the platform classes `AddonSetting` and the `ClientAreaHeadOutput` hook. It creates no tables of its own; its settings live in the platform's `addon_settings` store (encrypted at rest, like every addon's).

## Install

Extract `dist/gvps-theme-settings-1.0.0.zip` into `modules/Addons` — the archive already contains the top-level `GvpsThemeSettings/` folder. Then activate **GVPS Theme Settings** under **Extensions** (`/admin/config/addons/modules`) and open its page to see the current values and change them.

The addon has no tables and no dependencies; activation is just a switch.

## The settings contract

The theme consumes exactly these values. Both sides implement the same contract; this table is the source of truth.

| Setting | Values | Published as |
|---|---|---|
| Navigation layout | `topbar` \| `sidebar` | `html[data-gvps-nav="..."]` |
| Default appearance | `light` \| `dark` \| `system` | `html[data-gvps-appearance-default="..."]` |
| Client toggle allowed | `1` \| `0` | `html[data-gvps-allow-toggle="1|0"]` |
| Accent color | preset → hex | CSS variable `--gvps-accent` (e.g. `#2878E5`) |
| Density | `comfortable` \| `compact` | `html[data-gvps-density="..."]` |
| Font preset | `system` \| `inter` | CSS variable `--gvps-font-family` |
| Logo URL | URL or empty | CSS variable `--gvps-logo-url` as `url("...")` |
| Favicon URL | URL or empty | `<link rel="icon" href="...">` |

Accent presets: blue `#2878E5` (default), teal `#0F8B8D`, violet `#6D5CE8`, amber `#C87918`.

## Settings

| Setting | Default | Meaning |
|---|---|---|
| Navigation layout | Topbar | The client navigation renders as a horizontal topbar or as a vertical sidebar that collapses to a drawer on phones. |
| Default appearance | Follow the system | What a visitor sees before choosing: their system preference, forced light, or forced dark. |
| Let visitors switch light/dark | On | Off forces the default appearance on everyone. |
| Accent color | Blue | Primary buttons, links and highlights. Presets only. |
| Density | Comfortable | `Compact` tightens the theme's spacing and paddings. |
| Font preset | System UI stack | `Inter` switches to the font the theme bundles. |
| Logo URL | (empty) | Overrides the theme's own logo. `https://...`, a path like `/themes/gvps/assets/logo.svg`, or an image data URI. |
| Favicon URL | (empty) | Overrides the platform favicon. Same accepted forms. |

## How the values reach the page

When the addon is active, `hooks.php` registers a callback on `ClientAreaHeadOutput` — echoed at the end of the head of every client-facing page (client area, sign-in and sign-up, home page, legal pages). It prints:

1. A `<style>` block declaring the CSS variables (`--gvps-accent`, `--gvps-font-family`, and `--gvps-logo-url` when a logo is set) on `:root`.
2. A tiny inline `<script>` that tags the `<html>` element with `data-gvps-nav`, `data-gvps-appearance-default`, `data-gvps-allow-toggle` and `data-gvps-density`. The attributes go on via script because the head hook runs after the `<html>` tag is already open — the script is inline and synchronous, so the attributes exist before the body renders.
3. The favicon `<link rel="icon">` when a favicon URL is configured and passes the URL guard.

Values are preset-bound and guarded:

- Layout, appearance, accent, density and font values are read through whitelists — anything unexpected falls back to the documented default.
- Logo and favicon URLs must be `http(s)`, a relative path, or an image data URI (`data:image/png|jpeg|gif|webp|svg+xml`). Quotes, backslashes, angle brackets and control characters are stripped so the value cannot leave its CSS string or attribute, and every other scheme (`javascript:`, `ftp:`, non-image `data:`) is rejected outright — the theme default stays.
- Every settings read is wrapped so a missing `addon_settings` table (install/migration in progress) can never break a client page.

## Admin page

URL: `/admin/config/addons/modules/gvps_theme_settings` (the sidebar entry is registered in `GvpsThemeSettingsModule::sidebar()`).

The page shows every setting with its current effective value, plus a short explanation of the contract. Settings are edited on the same page; the theme picks the change up on the next page view (nothing is cached by the addon).

## What it does not do

- It does not style anything itself — the theme owns the CSS; the addon only publishes variables and attributes.
- It does not touch the admin area's own appearance.
- It offers no arbitrary CSS, custom hex colors or free-form font values — bounded presets only.
- It does not store per-theme or per-page overrides; one global set of values.

## Compatibility

Built against PNLCS 1.37.0's addon contract (`App\Contracts\AddonModuleInterface`, `AddonController` settings flow) and tested shape-wise against the reference addon `modules/Addons/SslNavVisibility`. Works with the core client layout and the GVPS theme; other themes simply ignore the attributes and variables.

## Troubleshooting

- **Theme not reacting to settings**: check the theme is the active one and that the addon is active (`Extensions`); the contract table above lists what the theme must read.
- **Logo or favicon not applied**: the URL guard rejected the value — use `https://`, a site-relative path, or an image data URI, and check the admin page's value line.
- **Settings not saved**: settings live under the addon's admin page (`/admin/config/addons/modules/gvps_theme_settings`), not in the general settings.

## Version and changelog

| Version | Date | Changes |
|---|---|---|
| 1.0.0 | 2026-12-12 | Initial release: the shared theme-settings contract (navigation layout, appearance policy, accent preset, density, font preset, logo, favicon); client-area head injection via `ClientAreaHeadOutput`. |
