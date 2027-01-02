<div align="center">

# GVPS for PNLCS

**Server modules, addons and themes for [PNLCS](https://pnlcs.com) - the open-source alternative to WHMCS.**

[![PNLCS](https://img.shields.io/badge/PNLCS-1.36%2B-1f6feb?style=for-the-badge)](https://pnlcs.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-777bb4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Packages](https://img.shields.io/badge/packages-5-0ea5e9?style=for-the-badge)](#what-is-in-this-repo)
[![Core files](https://img.shields.io/badge/core_files-untouched-16a34a?style=for-the-badge)](#what-is-in-this-repo)

Designed by **Storm Moran**

</div>

---

Five drop-in packages for the PNLCS back office, front end and checkout flow: one server module, three addons and a theme. Extract, activate, configure. Nothing edits a PNLCS core file, and versioned ZIPs for every package ship in [`dist/`](dist).

## Contents

- [What is in this repo](#what-is-in-this-repo)
- [Requirements](#requirements)
- [Install](#install)
- [The Linode server module](#the-linode-server-module)
- [The SSL Nav Visibility addon](#the-ssl-nav-visibility-addon)
- [The Cloudzy theme and Cloudzy Studio](#the-cloudzy-theme-and-cloudzy-studio)
- [The Checkout Credit addon](#the-checkout-credit-addon)
- [Repository layout](#repository-layout)
- [Building the ZIPs](#building-the-zips)
- [Verification and tests](#verification-and-tests)

## What is in this repo

| Package | Source | Installs to | Version |
|---|---|:---:|---|
| **Linode (Akamai) server module** | `modules/Servers/Linode/` | `modules/Servers/Linode` | 1.0.4 |
| **SSL Nav Visibility addon** | `modules/Addons/SslNavVisibility/` | `modules/Addons/SslNavVisibility` | 1.0.2 |
| **Cloudzy Studio addon** | `modules/Addons/CloudzyStudio/` | `modules/Addons/CloudzyStudio` | 1.2.1 |
| **Cloudzy theme** | `themes/cloudzy/` | `themes/cloudzy` | 1.2.0 |
| **Checkout Credit addon** | `modules/Addons/CheckoutCredit/` | `modules/Addons/CheckoutCredit` | 1.0.2 |
| **Packaged installs** | `dist/*.zip` | - | per release |

## Requirements

| Requirement | Needed by |
|---|---|
| PNLCS **1.36 - 1.x** | Linode server module |
| PNLCS **1.37 - 1.x** | Cloudzy theme and Cloudzy Studio |
| PNLCS **1.40.0** (tested with MariaDB, still compatible with **1.38.0**) | Checkout Credit addon |
| **PHP 8.4**, the version PNLCS runs | everything |
| A **Linode account** and a Personal Access Token | Linode module |

Nothing else. The Linode module uses platform features PNLCS already ships (settings storage, panels, API retries), and the addons have no manifest of their own - they run inside the same install.

Checkout Credit has no theme dependency, schema changes, cron task or core edits; restart long-running workers after activating or deactivating it.

## Install

### Linode server module

```text
dist/linode-server-module-v1.0.4.zip  ->  modules/Servers/
```

1. Extract the ZIP into `modules/Servers/` under the PNLCS root.
2. Enable **Linode (Akamai)** under **Setup → Modules**.
3. Add a server under **Setup → Servers** and paste your Linode API token.
4. Create a product and pick the Linode plan.

Full guide: [`modules/Servers/Linode/README.md`](modules/Servers/Linode/README.md)

### SSL Nav Visibility addon

```text
dist/ssl-nav-visibility-addon-1.0.2.zip  ->  modules/Addons/
```

The archive already contains the top-level `SslNavVisibility/` folder. Activate **SSL Nav Visibility** under Extensions (or **Setup → Modules → Addons**).

Details: [`modules/Addons/SslNavVisibility/README.md`](modules/Addons/SslNavVisibility/README.md)

### Cloudzy theme

```text
dist/cloudzy-theme-v1.2.0.zip  ->  themes/
```

The archive contains the top-level `cloudzy/` folder. **Replacing an older Cloudzy build: delete the old `themes/cloudzy` folder first** (after a backup) — the rebuild removes many files, and stale leftovers break nothing but bloat. Then extract, or upload the ZIP on **Setup → Appearance → Themes**, and activate **Cloudzy**. The theme works on its own with its shipped Clearwater palette.

After replacing an older build, run `php artisan view:clear && php artisan optimize` as the web user.

Full guide: [`themes/cloudzy/README.md`](themes/cloudzy/README.md)

### Cloudzy Studio addon

```text
dist/cloudzy-studio-v1.2.1.zip  ->  modules/Addons/
```

The archive contains the top-level `CloudzyStudio/` folder. If an earlier Cloudzy Studio build was installed, extract the new folder and run `php artisan migrate --force` once as the web user before activation; this flattens the old tables and carries saved Looks and brand over. Activate **Cloudzy Studio** under Extensions; it adds the Style Builder, live drag-and-drop Website builder, public-page and email-template editors, Brand/white-label, Theme manager and style library at `/admin/cloudzy`. While Cloudzy is the active theme, Studio fully owns Setup → Appearance: the core Appearance routes and admin links are redirected into Studio; switching themes or deactivating Studio restores the core editor.

Full guide: [`modules/Addons/CloudzyStudio/README.md`](modules/Addons/CloudzyStudio/README.md)

### Checkout Credit addon

```text
dist/checkout-credit-addon-1.0.2.zip  ->  modules/Addons/
```

The archive contains the top-level `CheckoutCredit/` folder. Extract it into `modules/Addons/` so `CheckoutCredit/CheckoutCreditModule.php` exists, then activate **Checkout Credit** under Extensions. Restart long-running workers and check the addon's status page; deactivation also requires restarting workers. Keep the folder across PNLCS updates and retest a credit checkout in staging after upgrades.

Full guide: [`modules/Addons/CheckoutCredit/README.md`](modules/Addons/CheckoutCredit/README.md)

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

- Automatic mode (default) checks for a visible, in-stock, priced SSL product assigned to an active module with all required settings.
- Always show / always hide override the automatic decision.
- The admin page shows each enabled check, the effective decision and the reason.

It hides the navigation entry in the core client navbar and Cloudzy sidebar, topbar and dual-layout context navigation. The SSL page stays reachable by URL.

Full documentation: [`modules/Addons/SslNavVisibility/README.md`](modules/Addons/SslNavVisibility/README.md)

## The Cloudzy theme and Cloudzy Studio

> A clean, Lagom-style PNLCS 1.37+ theme with a Style Builder behind it.

- One client navigation layout (sidebar or topbar, left/right, collapsible rail, comfortable/compact density, condensed rhythm, standard/minimal footer, boxed content) and one design-token system: every colour, font, radius and shadow is generated from your brand.
- The public homepage, legal and auth pages are restyled through the 56 theme tokens plus `website.css`, including the homepage sections PNLCS's own builder manages. Cloudzy Studio maps supported native sections into editable widgets and can render live products, domain prices and Docker apps.
- Cloudzy Studio adds the admin screens: **Style** (Style Builder with live preview and dark-mode toggle), **Website** (live drag-and-drop canvas homepage builder), **Pages** (per-page overrides for About, SSL, the mail setup guide and the legal documents), **Email templates** (core email wording per language with visual blocks), **Brand** (identity, admin navigation colors and spacing, white-label, logo and favicon), **Theme** (activate, upload, download, delete) and **Library** (saved styles, export/import, diagnostics, reset).
- While Cloudzy and Cloudzy Studio are both active, Studio fully replaces PNLCS Appearance server-side (middleware intercepts the 17 core Appearance routes and the admin links are retargeted); no core file is edited, and the core editor returns untouched when Cloudzy is not the active theme or the addon is deactivated.
- Everything is stored in PNLCS's `addon_settings` table; the addon owns no database tables, and the theme keeps working if the addon is deactivated.

## The Checkout Credit addon

A standalone addon for the early `InvoicePaid` event on new orders paid with account credit. It records the credit amount requested by core, lets the normal PNLCS order flow finish linking the invoice, applying promotions and screening the order, then hands a pending order with an unpaid invoice to PNLCS's locked `applyCredit`. PNLCS handles payment, manual approval rules, provisioning and retries as usual.

The addon does not reconcile old orders or start queue workers. It skips registration with a warning if another provider already binds `OrderService` or `InvoiceService`. It has no theme dependency, schema changes, cron task or core edits.

Full guide: [`modules/Addons/CheckoutCredit/README.md`](modules/Addons/CheckoutCredit/README.md)

## Repository layout

```text
.
├── modules/
│   ├── Servers/
│   │   └── Linode/               Linode (Akamai) server module
│   └── Addons/
│       ├── CheckoutCredit/      Checkout Credit addon
│       ├── CloudzyStudio/       Cloudzy Studio admin addon
│       └── SslNavVisibility/    SSL nav addon
├── themes/
│   └── cloudzy/                 Cloudzy theme
├── dist/                        packaged ZIPs, one per release
└── tools/                       packaging scripts
```

## Building the ZIPs

Each release gets a NEW versioned archive - existing ones are never overwritten. ZIP entries use forward slashes. The Cloudzy packaging scripts exclude local state and dependencies (`.mimosa`, `.git`, `node_modules` and `.phpunit.cache`); the Linode build excludes `.mimosa`.

| Package | Version | Current archive in `dist/` | Previous archive in `dist/` | Built by |
|---|---|---|---|---|
| Linode module | 1.0.3 | `dist/linode-server-module-v1.0.3.zip` | `dist/linode-server-module-v1.0.2.zip` | `tools/package-linode.sh` / `.ps1`, `Linode/` prefix; test flow per [`modules/Servers/Linode/test-suite.md`](modules/Servers/Linode/test-suite.md) |
| SSL Nav Visibility | 1.0.2 | `dist/ssl-nav-visibility-addon-1.0.2.zip` | `dist/ssl-nav-visibility-addon-1.0.1.zip` | `tools/package-addon.sh` / `.ps1`, `SslNavVisibility/` folder |
| Cloudzy theme | 1.1.0 | `dist/cloudzy-theme-v1.1.0.zip` | `dist/cloudzy-theme-v1.0.3.zip` | `tools/package-cloudzy.sh` / `.ps1`, `cloudzy/` folder |
| Cloudzy Studio | 1.2.1 | `dist/cloudzy-studio-v1.2.1.zip` | `dist/cloudzy-studio-v1.2.0.zip` | `tools/package-cloudzy.sh` / `.ps1`, `CloudzyStudio/` folder |
| Checkout Credit | 1.0.2 | `dist/checkout-credit-addon-1.0.2.zip` | `dist/checkout-credit-addon-1.0.1.zip` | `tools/package-addon.sh` / `.ps1`, `CheckoutCredit/` folder |

Older archives stay in `dist/` and remain immutable; every release is a NEW filename, never an overwrite. The current release archives above are built with the packaging scripts in `tools/`. The scripts derive versions from `themes/cloudzy/theme.json` (Cloudzy theme, currently `1.1.0` with `asset_version` `1.3.7`), `CloudzyStudioModule::getVersion()`, `modules/Servers/Linode/pnlcs.json` and `<Addon>Module::getVersion()` (all overridable). Cloudzy and Linode archives carry `-v<version>`; the addon archives use `<base>-<version>` without the `v`, matching their existing checked-in names. Never overwrite an existing archive: bump the package version and build a new filename.

## Verification and tests

- Run `php -l` on changed module/addon PHP files; validate Linode `pnlcs.json` and the Cloudzy theme `theme.json` as JSON.
- Check ZIP entry names use forward slashes.
- From the repo root, run the Cloudzy Studio JavaScript tests:

```bash
node --test modules/Addons/CloudzyStudio/tests/*.test.cjs
```

- From the repo root, run the Cloudzy theme Node tests:

```bash
node --test themes/cloudzy/tests/*.test.cjs
```

In the monorepo, set `PNLCS_ROOT` to a PNLCS installation containing `vendor/autoload.php` or the rendered tests are skipped; set `PHP_BINARY` if PHP is outside `PATH` (details in [`themes/cloudzy/README.md`](themes/cloudzy/README.md)).

The PHPUnit suites must run inside a PNLCS install because they bootstrap its `vendor/autoload.php`. From the package directories:

```bash
cd modules/Addons/CloudzyStudio
../../../vendor/bin/phpunit -c phpunit.xml

cd modules/Addons/SslNavVisibility
../../../vendor/bin/phpunit -c phpunit.xml
```

The Linode suite uses `RefreshDatabase`; run it only with an uncached Laravel config and an isolated MariaDB test database. Its default in-memory SQLite config fails on PNLCS 1.38 core migrations that use MySQL-only SQL. Never point the tests at a live or development database. Follow [`modules/Servers/Linode/test-suite.md`](modules/Servers/Linode/test-suite.md) and the local `AGENTS.md` guidance, including its test-database setup, before running:

```bash
cd modules/Servers/Linode
../../../vendor/bin/phpunit -c phpunit.xml
```

The current full Linode suite is **271 tests / 1,424 assertions** (`LinodeModuleTest`, `LinodeShellTest`, `LinodeLossGuardTest` and `LinodeTransferBillingTest`), run against an isolated disposable MariaDB database. Cloudzy Studio plus SSL Nav Visibility PHPUnit: **335 tests / 6,105 assertions**; combined theme/Studio Node suites: **132 tests**. These counts are pre-change baselines and will move as tests are added.

For the Checkout Credit regression check, from the PNLCS root use a disposable MariaDB database named `checkout_<10 lowercase hex>` and a dedicated user of the same name, with its credentials set in the environment. Prepare the required fixture data and leave servers, jobs, orders and failed_jobs empty, then run:

```bash
php modules/Addons/CheckoutCredit/tests/checkout.php
```

The test changes fixture data; discard the database afterwards.

---

<div align="center">

**Built for PNLCS** - designed by Storm Moran

</div>
