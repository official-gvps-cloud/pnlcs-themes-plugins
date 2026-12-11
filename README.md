# GVPS for PNLCS

Three drop-in products for [PNLCS](https://pnlcs.com), the open-source WHMCS alternative: the **GVPS theme**, the **Linode (Akamai) server module** and the **SSL Nav Visibility addon**. Each one drops straight into a PNLCS install (see the table below for where every folder goes), and packaged ZIPs are in `dist/`. Designed by Storm Moran.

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
| `theme/gvps/` | PNLCS `themes/gvps` | 1.0.0 (`theme/gvps/theme.json`) |
| `modules/Servers/Linode/` | PNLCS `modules/Servers/Linode` | 1.12.2 (`pnlcs.json`) |
| `modules/Addons/SslNavVisibility/` | PNLCS `modules/Addons/SslNavVisibility` | 1.0.0 (class `getVersion()`; no manifest) |
| `prototypes/gvps-theme.html` | standalone design preview | — |
| `dist/*.zip` | packaged installs: `gvps-theme.zip`, `linode-server-module.zip`, `ssl-nav-visibility-addon.zip` | — |

The repo theme folder is `theme/gvps` (singular); the PNLCS install target is `themes/gvps`.

## Requirements

- PNLCS `>=1.36 <2` (declared by `theme/gvps/theme.json` and `modules/Servers/Linode/pnlcs.json`).
- PHP 8.4, the version PNLCS runs.
- The Linode module additionally requires the platform contracts `config@1`, `panel@1` and `retry@1`.
- The addon has no manifest; it runs inside the same PNLCS install.

## Install

### GVPS theme

Upload `dist/gvps-theme.zip` under Setup → Appearance and activate **GVPS**. A custom logo and favicon can be set on the same screen.

### Linode server module

Extract `dist/linode-server-module.zip` into `modules/Servers`, enable **Linode (Akamai)** under Setup → Modules, then configure a server under Setup → Servers and set up the product. Full guide: [modules/Servers/Linode/README.md](modules/Servers/Linode/README.md).

### SSL Nav Visibility addon

Extract `dist/ssl-nav-visibility-addon.zip` into `modules/Addons` — the archive already contains the top-level `SslNavVisibility/` folder — then activate **SSL Nav Visibility** under Extensions (or Setup → Modules → Addons). Details: [modules/Addons/SslNavVisibility/README.md](modules/Addons/SslNavVisibility/README.md).

## The GVPS theme

A full client theme with a shadcn-style component language and GitHub-flavored colors, in light and dark. It is 10 files under `theme/gvps/`.

### Design

| Aspect | Details |
|---|---|
| Structure | shadcn-style: hairline 1px borders, 6/8/12px radii, layered subtle shadows, pill badges, 3px focus rings, generous spacing |
| Palette | GitHub Primer: light `#ffffff`/`#f6f8fa`, dark `#0d1117`/`#161b22`, borders `#d0d7de`, text `#1f2328`, links/focus `#0969da`, success `#1a7f37`, danger `#cf222e`, warning `#9a6700` |
| Typography | Inter, tight heading tracking |
| Tokens | `theme.json` carries 56 light color tokens plus a separate 17-key `dark_colors` palette |
| Supports | `dark-mode`, `white-label`, `section-builder` |

### What it covers

| Area | Files |
|---|---|
| Marketing site | `views/sections/styles.blade.php` (hero, nav, plans, VPS, stats, FAQ, testimonials, CTA, footer) |
| Client area | `views/client/layouts/app.blade.php` shell, `assets/css/theme.css`, and the component classes the client views use |
| Auth | `views/client/auth/login.blade.php`, `register.blade.php`, plus the shared `auth/partials/theme-head.blade.php` |
| Errors | `views/errors/404.blade.php`, `500.blade.php` |
| Preview | `screenshot.svg`, and `prototypes/gvps-theme.html` for a standalone preview |

The admin area is not overridden; it picks up the theme's color tokens.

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

- **Linode module** (`dist/linode-server-module.zip`): the only ZIP with a build script in this workspace. It packages the git-tracked module files with LF line endings under a `Linode/` prefix.
- **Theme** (`dist/gvps-theme.zip`): packaged manually. The archive must contain a top-level `gvps/` folder with the theme files.
- **Addon** (`dist/ssl-nav-visibility-addon.zip`): packaged manually. The archive must contain a top-level `SslNavVisibility/` folder with the addon files.

## Verification and tests

- `php -l` is clean on all module PHP files.
- `theme.json` and `pnlcs.json` parse as valid JSON.
- Blade directive balance was checked across all theme overrides.
- ZIP entry names use forward slashes, so the archives extract correctly on Linux.
- The module test suite runs inside a PNLCS install (it needs the install's vendor autoload):

  ```
  cd modules/Servers/Linode
  ../../../vendor/bin/phpunit -c phpunit.xml
  ```

- Visual check: open `prototypes/gvps-theme.html` in a browser.
