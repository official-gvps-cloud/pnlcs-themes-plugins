# GVPS for PNLCS

This repo contains the **Linode (Akamai) server module**, the **SSL Nav Visibility addon**, the **Cloudzy theme** and its **Cloudzy Studio addon** for [PNLCS](https://pnlcs.com), the open-source alternative to WHMCS. The plugins and theme in this repo are designed by Storm Moran. Each one drops straight into a PNLCS install (see the table below for where every folder goes), and packaged ZIPs are in `dist/`.

## Contents

- [What's in this repo](#whats-in-this-repo)
- [Requirements](#requirements)
- [Install](#install)
- [The Linode server module](#the-linode-server-module)
- [The SSL Nav Visibility addon](#the-ssl-nav-visibility-addon)
- [The Cloudzy theme and Cloudzy Studio](#the-cloudzy-theme-and-cloudzy-studio)
- [Building the ZIPs](#building-the-zips)
- [Verification and tests](#verification-and-tests)

## What's in this repo

| Path | Install target | Version |
|---|---|---|
| `modules/Servers/Linode/` | PNLCS `modules/Servers/Linode` | 1.12.18 (`pnlcs.json`) |
| `modules/Addons/SslNavVisibility/` | PNLCS `modules/Addons/SslNavVisibility` | 1.0.0 (class `getVersion()`; no manifest) |
| `modules/Addons/CloudzyStudio/` | PNLCS `modules/Addons/CloudzyStudio` | 1.0.0 (class `getVersion()`) |
| `themes/cloudzy/` | PNLCS `themes/cloudzy` | 1.0.0 (`theme.json`) |
| `dist/*.zip` | packaged installs, versioned per release | — |

## Requirements

- PNLCS `>=1.36 <2` for the Linode module (declared by `modules/Servers/Linode/pnlcs.json`).
- PNLCS `>=1.37 <2` for the Cloudzy theme and Cloudzy Studio addon.
- PHP 8.4, the version PNLCS runs.
- The Linode module additionally requires the platform contracts `config@1`, `panel@1` and `retry@1`.
- The addons have no manifest; they run inside the same PNLCS install.

## Install

### Linode server module

Extract `dist/linode-server-module-1.12.18.zip` into `modules/Servers`, enable **Linode (Akamai)** under Setup → Modules, then configure a server under Setup → Servers and set up the product. Full guide: [modules/Servers/Linode/README.md](modules/Servers/Linode/README.md).

### SSL Nav Visibility addon

Extract `dist/ssl-nav-visibility-addon.zip` into `modules/Addons` — the archive already contains the top-level `SslNavVisibility/` folder — then activate **SSL Nav Visibility** under Extensions (or Setup → Modules → Addons). Details: [modules/Addons/SslNavVisibility/README.md](modules/Addons/SslNavVisibility/README.md).

### Cloudzy theme

Extract `dist/cloudzy-theme-1.0.0.zip` into `themes/` (the archive contains the top-level `cloudzy/` folder), or upload it on **Setup → Appearance → Themes**, then activate **Cloudzy**. The theme works on its own with its Cumulus palette. Full guide: [themes/cloudzy/README.md](themes/cloudzy/README.md).

### Cloudzy Studio addon

Extract `dist/cloudzy-studio-1.0.0.zip` into `modules/Addons` — the archive contains the top-level `CloudzyStudio/` folder — then activate **Cloudzy Studio** under Extensions. It adds the palette, layout and page editor at `/admin/cloudzy`. Full guide: [modules/Addons/CloudzyStudio/README.md](modules/Addons/CloudzyStudio/README.md).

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

## The Cloudzy theme and Cloudzy Studio

- A bold, admin-customizable theme for PNLCS 1.37+: the Stratosphere design language, six complete Looks, and a client shell with single, dual (primary + contextual) or collapsible sidebar modes.
- Cloudzy Studio adds the admin screens: per-token color pickers, layout controls, per-page design and layout overrides, structured sections, draft/publish, revisions, SEO fields, saved Looks and JSON export/import.
- Public marketing pages get the full section library; transactional client pages get promo/help blocks only; sign-in, checkout and legal pages are design-only so PNLCS keeps owning their forms.
- Everything is stored through PNLCS's settings and the addon's own three tables. No core file is edited, and the theme keeps working if the addon is deactivated.

## Building the ZIPs

Each release gets a NEW versioned archive — existing ones are never overwritten. Entries use forward slashes and `.mimosa` is excluded so the archives extract correctly on Linux.

- **Linode module** (`dist/linode-server-module-<version>.zip`): built by the module's build script, packaging the git-tracked module files under a `Linode/` prefix.
- **SSL Nav Visibility addon** (`dist/ssl-nav-visibility-addon.zip`): packaged manually, top-level `SslNavVisibility/` folder.
- **Cloudzy theme** (`dist/cloudzy-theme-<version>.zip`) and **Cloudzy Studio** (`dist/cloudzy-studio-<version>.zip`): built by `tools/package-cloudzy.ps1`, with top-level `cloudzy/` and `CloudzyStudio/` folders.

## Verification and tests

- `php -l` is clean on all module and addon PHP files.
- `pnlcs.json` parses as valid JSON.
- ZIP entry names use forward slashes, so the archives extract correctly on Linux.
- The module test suite runs inside a PNLCS install (it needs the install's vendor autoload):

  ```
  cd modules/Servers/Linode
  ../../../vendor/bin/phpunit -c phpunit.xml
  ```

- The Cloudzy Studio suite runs the same way:

  ```
  cd modules/Addons/CloudzyStudio
  ../../../vendor/bin/phpunit -c phpunit.xml
  ```