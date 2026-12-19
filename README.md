<div align="center">

# GVPS for PNLCS

**Server modules, addons and themes for [PNLCS](https://pnlcs.com) - the open-source alternative to WHMCS.**

[![PNLCS](https://img.shields.io/badge/PNLCS-1.36%2B-1f6feb?style=for-the-badge)](https://pnlcs.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-777bb4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Packages](https://img.shields.io/badge/packages-4-0ea5e9?style=for-the-badge)](#what-is-in-this-repo)
[![Core files](https://img.shields.io/badge/core_files-untouched-16a34a?style=for-the-badge)](#what-is-in-this-repo)

Designed by **Storm Moran**

</div>

---

Two packages for the PNLCS back office and two for its front end, all drop-in: extract, activate, configure. Nothing edits a PNLCS core file, and versioned ZIPs for every package ship in [`dist/`](dist).

## Contents

- [What is in this repo](#what-is-in-this-repo)
- [Requirements](#requirements)
- [Install](#install)
- [The Linode server module](#the-linode-server-module)
- [The SSL Nav Visibility addon](#the-ssl-nav-visibility-addon)
- [The Cloudzy theme and Cloudzy Studio](#the-cloudzy-theme-and-cloudzy-studio)
- [Repository layout](#repository-layout)
- [Building the ZIPs](#building-the-zips)
- [Verification and tests](#verification-and-tests)

## What is in this repo

| Package | Source | Installs to | Version |
|---|---|:---:|---|
| **Linode (Akamai) server module** | `modules/Servers/Linode/` | `modules/Servers/Linode` | 1.1.5 |
| **SSL Nav Visibility addon** | `modules/Addons/SslNavVisibility/` | `modules/Addons/SslNavVisibility` | 1.0.0 |
| **Cloudzy Studio addon** | `modules/Addons/CloudzyStudio/` | `modules/Addons/CloudzyStudio` | 1.4.5 |
| **Cloudzy theme** | `themes/cloudzy/` | `themes/cloudzy` | 1.1.9 |
| **Packaged installs** | `dist/*.zip` | - | per release |

## Requirements

| Requirement | Needed by |
|---|---|
| PNLCS **1.36 - 1.x** | Linode server module |
| PNLCS **1.37 - 1.x** | Cloudzy theme and Cloudzy Studio |
| **PHP 8.4**, the version PNLCS runs | everything |
| A **Linode account** and a Personal Access Token | Linode module |

Nothing else. The Linode module uses platform features PNLCS already ships (settings storage, panels, API retries), and the addons have no manifest of their own - they run inside the same install.

## Install

### Linode server module

```text
dist/linode-server-module-v1.0.1.zip  ->  modules/Servers/
```

1. Extract the ZIP into `modules/Servers/` under the PNLCS root.
2. Enable **Linode (Akamai)** under **Setup → Modules**.
3. Add a server under **Setup → Servers** and paste your Linode API token.
4. Create a product and pick the Linode plan.

Full guide: [`modules/Servers/Linode/README.md`](modules/Servers/Linode/README.md)

### SSL Nav Visibility addon

```text
dist/ssl-nav-visibility-addon-1.0.0.zip  ->  modules/Addons/
```

The archive already contains the top-level `SslNavVisibility/` folder. Activate **SSL Nav Visibility** under Extensions (or **Setup → Modules → Addons**).

Details: [`modules/Addons/SslNavVisibility/README.md`](modules/Addons/SslNavVisibility/README.md)

### Cloudzy theme

```text
dist/cloudzy-theme-v1.0.1.zip  ->  themes/
```

The archive contains the top-level `cloudzy/` folder. **Replacing an older Cloudzy build: delete the old `themes/cloudzy` folder first** (after a backup) — the rebuild removes many files, and stale leftovers break nothing but bloat. Then extract, or upload the ZIP on **Setup → Appearance → Themes**, and activate **Cloudzy**. The theme works on its own with its shipped Clearwater palette.

Full guide: [`themes/cloudzy/README.md`](themes/cloudzy/README.md)

### Cloudzy Studio addon

```text
dist/cloudzy-studio-v1.0.1.zip  ->  modules/Addons/
```

The archive contains the top-level `CloudzyStudio/` folder. Activate **Cloudzy Studio** under Extensions; it adds the Style Builder, live drag-and-drop Website builder, Brand/white-label, Theme manager and style library at `/admin/cloudzy`. While Cloudzy is the active theme, Studio fully owns Setup → Appearance: the core Appearance routes and admin links are redirected into Studio; switching themes or deactivating Studio restores the core editor.

Full guide: [`modules/Addons/CloudzyStudio/README.md`](modules/Addons/CloudzyStudio/README.md)

## The Linode server module

> Sell and provision Linode compute instances without leaving PNLCS.

- Create, suspend, unsuspend, terminate, resize and reset the root password through the Linode API v4.
- Idempotent create: retries never buy a second instance.
- Live catalog drop-downs (regions, types, images) in the product form, with a cached catalog and fallback to text ids.
- Usage tiles including Disk I/O and Swap counters, synced from the API per service.
- API token stored encrypted in the `access_hash` column on the server record.
- Test suite with every HTTP call faked: no token needed.

Full documentation: [`modules/Servers/Linode/README.md`](modules/Servers/Linode/README.md)

## The SSL Nav Visibility addon

> Hide the SSL nav entry until SSL is actually sellable.

- Automatic mode (default) checks that an SSL module is active with its API credentials set, and that a visible, in-stock, priced SSL product exists.
- Always show / always hide override the automatic decision.
- The admin page shows each condition, the effective decision and the reason.

It hides the navigation entry in both the core client navbar and the Cloudzy theme navigation (sidebar and topbar; the SSL page stays reachable by URL) and never touches core files or the admin area.

Full documentation: [`modules/Addons/SslNavVisibility/README.md`](modules/Addons/SslNavVisibility/README.md)

## The Cloudzy theme and Cloudzy Studio

> A clean, Lagom-style PNLCS 1.37+ theme with a Style Builder behind it.

- One client navigation layout (sidebar or topbar, left/right, collapsible rail, comfortable/compact density, condensed rhythm, standard/minimal footer, boxed content) and one design-token system: every colour, font, radius and shadow is generated from your brand.
- The public homepage, legal and auth pages are restyled through the 56 theme tokens plus `website.css`, including the homepage sections PNLCS's own builder manages. Cloudzy Studio maps supported native sections into editable widgets and can render live products, domain prices and Docker apps.
- Cloudzy Studio adds the admin screens: **Style** (Style Builder with live preview and dark-mode toggle), **Website** (live drag-and-drop canvas homepage builder), **Brand** (identity plus white-label, logo and favicon), **Theme** (activate, upload, download, delete) and **Library** (saved styles, export/import, diagnostics, reset).
- While Cloudzy and Cloudzy Studio are both active, Studio fully replaces PNLCS Appearance server-side (middleware intercepts the 17 core Appearance routes and the admin links are retargeted); no core file is edited, and the core editor returns untouched when Cloudzy is not the active theme or the addon is deactivated.
- Everything is stored in PNLCS's `addon_settings` table; the addon owns no database tables, and the theme keeps working if the addon is deactivated.

## Repository layout

```text
.
├── modules/
│   ├── Servers/
│   │   └── Linode/               Linode (Akamai) server module
│   └── Addons/
│       ├── CloudzyStudio/       Cloudzy Studio admin addon
│       └── SslNavVisibility/    SSL nav addon
├── themes/
│   └── cloudzy/                 Cloudzy theme
├── dist/                        packaged ZIPs, one per release
└── tools/                       packaging scripts
```

## Building the ZIPs

Each release gets a NEW versioned archive - existing ones are never overwritten. Entries use forward slashes and `.mimosa` is excluded so the archives extract correctly on Linux.

| Package | Archive | Built by |
|---|---|---|
| Linode module | `dist/linode-server-module-<version>.zip` | the module build script, `Linode/` prefix |
| SSL Nav Visibility | `dist/ssl-nav-visibility-addon-<version>.zip` | packaged manually, `SslNavVisibility/` folder |
| Cloudzy theme | `dist/cloudzy-theme-<version>.zip` | `tools/package-cloudzy.sh` (bash) / `.ps1`, `cloudzy/` folder |
| Cloudzy Studio | `dist/cloudzy-studio-<version>.zip` | `tools/package-cloudzy.sh` (bash) / `.ps1`, `CloudzyStudio/` folder |

## Verification and tests

- `php -l` is clean on all module and addon PHP files.
- `pnlcs.json` parses as valid JSON.
- ZIP entry names use forward slashes, so the archives extract correctly on Linux.
- The PHPUnit suites run inside a PNLCS install, because they need the install autoloader:

```bash
cd modules/Servers/Linode
../../../vendor/bin/phpunit -c phpunit.xml

cd modules/Addons/CloudzyStudio
../../../vendor/bin/phpunit -c phpunit.xml

cd modules/Addons/SslNavVisibility
../../../vendor/bin/phpunit -c phpunit.xml
```

---

<div align="center">

**Built for PNLCS** - designed by Storm Moran

</div>
