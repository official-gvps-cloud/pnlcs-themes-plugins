# GVPS for PNLCS

This repo contains the **GVPS theme**, the **Linode (Akamai) server module** and the **SSL Nav Visibility addon** for [PNLCS](https://pnlcs.com), the open-source alternative to WHMCS. The theme and plugins in this repo are designed by Storm Moran. Each one drops straight into a PNLCS install (see the table below for where every folder goes), and packaged ZIPs are in `dist/`.

## Contents

- [What's in this repo](#whats-in-this-repo)
- [Requirements](#requirements)
- [Install](#install)
- [The GVPS theme](#the-gvps-theme)
- [The Linode server module](#the-linode-server-module)
- [The SSL Nav Visibility addon](#the-ssl-nav-visibility-addon)
- [Building the ZIPs](#building-the-zips)
- [Verification and tests](#verification-and-tests)

## What's in this repo

| Path | Install target | Version |
|---|---|---|
| `themes/gvps/` | PNLCS `themes/gvps` | 2.0.3 (`theme.json`) |
| `modules/Addons/GvpsThemeSettings/` | PNLCS `modules/Addons/GvpsThemeSettings` | 1.0.0 |
| `modules/Servers/Linode/` | PNLCS `modules/Servers/Linode` | 1.12.8 (`pnlcs.json`) |
| `modules/Addons/SslNavVisibility/` | PNLCS `modules/Addons/SslNavVisibility` | 1.0.0 (class `getVersion()`; no manifest) |
| `prototypes/gvps-theme.html` | standalone design preview | — |
| `dist/*.zip` | packaged installs, versioned per release | — |

The theme folder is `themes/gvps` and matches the install target path.

## Requirements

- PNLCS `>=1.37 <2` for the theme (declared by `themes/gvps/theme.json`) and `>=1.36 <2` for the Linode module (declared by `modules/Servers/Linode/pnlcs.json`).
- PHP 8.4, the version PNLCS runs.
- The Linode module additionally requires the platform contracts `config@1`, `panel@1` and `retry@1`.
- The addon has no manifest; it runs inside the same PNLCS install.

### Windows development note

`public/themes` in a PNLCS install is a symlink to the `themes` directory. A plain Windows checkout (git without symlink support) materializes it as a text file, so theme assets 404 under `artisan serve`. Create a directory junction instead:

```bat
rmdir public\themes
mklink /J public\themes themes
```

Linux and production installs are unaffected (they keep the real symlink).

## Install

### GVPS theme

Upload `dist/gvps-theme-2.0.3.zip` under Setup → Appearance and activate **GVPS**. Then install the settings addon below to customize it.

### GVPS theme settings addon

Extract `dist/gvps-theme-settings-1.0.0.zip` into `modules/Addons` (top-level `GvpsThemeSettings/` folder) and activate **GVPS Theme Settings** under Extensions. Its settings screen controls nav layout, appearance default, accent, density, font, logo and favicon.

### Linode server module

Extract `dist/linode-server-module-1.12.8.zip` into `modules/Servers`, enable **Linode (Akamai)** under Setup → Modules, then configure a server under Setup → Servers and set up the product. Full guide: [modules/Servers/Linode/README.md](modules/Servers/Linode/README.md).

### SSL Nav Visibility addon

Extract `dist/ssl-nav-visibility-addon.zip` into `modules/Addons` — the archive already contains the top-level `SslNavVisibility/` folder — then activate **SSL Nav Visibility** under Extensions (or Setup → Modules → Addons). Details: [modules/Addons/SslNavVisibility/README.md](modules/Addons/SslNavVisibility/README.md).

## The GVPS theme

A complete Lagom-style client-area theme (v2.0.3) with a token-driven design system, in light and dark, plus a settings addon that lets admins customize it. Full documentation: [themes/gvps/README.md](themes/gvps/README.md).

### Design

| Aspect | Details |
|---|---|
| Structure | Token-driven pn-* vocabulary with sv-* compatibility for server-module panels; 6/8/12px radii, hairline borders, pill badges, focus-visible rings |
| Palette | Blue `#2878E5` accent by default (teal `#0F8B8D`, violet `#6D5CE8`, amber `#C87918` presets), light `#F4F7FB` page, dark `#101722` page |
| Typography | Inter or system font stack |
| Tokens | `theme.json` carries 56 light color tokens plus a `dark_colors` palette, merged over the Starter preset on activation |
| Supports | `dark-mode`, `white-label`, `section-builder`; requires PNLCS `>=1.37 <2` |

### What it covers

| Area | Files |
|---|---|
| Marketing site | `views/sections/styles.blade.php` |
| Client area | `views/client/layouts/app.blade.php` shell (topbar or sidebar mode, mobile drawer), `assets/css/theme.css`, P0 pages (services, invoices, tickets, account, domains) |
| Auth | Full set: login, register, forgot/reset password, two-factor, verify-email, confirm-sensitive, enable-two-factor, invite |
| Errors | 403, 404, 419, 500, maintenance |
| Legal | Reading layout + `theme.json` `legal` block (en) |
| Preview | `screenshot.svg` |

The admin area is not overridden; it picks up the theme's color tokens.

### Theme settings addon (GvpsThemeSettings)

`modules/Addons/GvpsThemeSettings` adds an admin settings screen for nav layout (topbar/sidebar), appearance default (light/dark/system) with client toggle, accent preset, density, font preset, logo and favicon. Settings persist in the platform's addon settings table and are injected into the client-area head via the `ClientAreaHeadOutput` hook; the theme degrades gracefully to its defaults when the addon is inactive.

A theme override replaces the upstream view file. If PNLCS updates `sections/styles.blade.php` or the client layout, compare with the new core version (Setup → Updates lists replaced views).

## The Linode server module

Full documentation: [modules/Servers/Linode/README.md](modules/Servers/Linode/README.md).

- Create, suspend, unsuspend, terminate, resize and reset the root password through the Linode API v4.
- Idempotent create: retries never buy a second instance.
- Live catalog drop-downs (regions, types, images) in the product form, with a cached catalog and fallback to text ids.
- Usage tiles including Disk I/O and Swap counters, synced from the API per service.
- API token stored in the server record's encrypted `access_hash` column.
- Test suite with every HTTP call faked: no token needed.

## The SSL Nav Visibility addon

Full documentation: [modules/Addons/SslNavVisibility/README.md](modules/Addons/SslNavVisibility/README.md).

- Hides the SSL nav entry until SSL is sellable.
- Automatic mode (default) checks that an SSL module is active with its API credentials set, and that a visible, in-stock, priced SSL product exists.
- Always show / always hide override the automatic decision.
- The admin page shows each condition, the effective decision and the reason.

It only hides the navigation entry (the SSL page stays reachable by URL) and never touches core files or the admin area.

## Building the ZIPs

Each release gets a NEW versioned archive - existing ones are never overwritten. Entries use forward slashes and `.mimosa` is excluded so the archives extract correctly on Linux.

- **Linode module** (`dist/linode-server-module-<version>.zip`): built by the module's build script, packaging the git-tracked module files under a `Linode/` prefix.
- **Theme** (`dist/gvps-theme-<version>.zip`): packaged manually. The archive contains a top-level `gvps/` folder with the theme files.
- **Theme settings addon** (`dist/gvps-theme-settings-<version>.zip`): packaged manually, top-level `GvpsThemeSettings/` folder.
- **SSL Nav Visibility addon** (`dist/ssl-nav-visibility-addon.zip`): packaged manually, top-level `SslNavVisibility/` folder.

## Verification and tests

- `php -l` is clean on all module and addon PHP files.
- `theme.json` and `pnlcs.json` parse as valid JSON.
- Blade directive balance was checked across all theme overrides.
- ZIP entry names use forward slashes, so the archives extract correctly on Linux.
- The theme + settings addon were verified end to end in a fresh PNLCS install: installed from the dist zips through the real managers, activated, settings round-trip through the admin form, all checked pages 200 with the contract markers, and the appearance resolver ordering fix re-verified in a real browser.
- The theme's full page set (P0 and P1) was then re-verified at 2.0.3 in a real browser against the verification install: 18 pages 200 with the theme stylesheet, sidebar layout and admin appearance default applied.
- The module test suite runs inside a PNLCS install (it needs the install's vendor autoload):

  ```
  cd modules/Servers/Linode
  ../../../vendor/bin/phpunit -c phpunit.xml
  ```

- Visual check: open `prototypes/gvps-theme.html` in a browser.
