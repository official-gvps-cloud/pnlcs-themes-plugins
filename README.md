# GVPS for PNLCS

This repo contains the **Linode (Akamai) server module** and the **SSL Nav Visibility addon** for [PNLCS](https://pnlcs.com), the open-source alternative to WHMCS. The plugins in this repo are designed by Storm Moran. Each one drops straight into a PNLCS install (see the table below for where every folder goes), and packaged ZIPs are in `dist/`.

## Contents

- [What's in this repo](#whats-in-this-repo)
- [Requirements](#requirements)
- [Install](#install)
- [The Linode server module](#the-linode-server-module)
- [The SSL Nav Visibility addon](#the-ssl-nav-visibility-addon)
- [Building the ZIPs](#building-the-zips)
- [Verification and tests](#verification-and-tests)

## What's in this repo

| Path | Install target | Version |
|---|---|---|
| `modules/Servers/Linode/` | PNLCS `modules/Servers/Linode` | 1.12.10 (`pnlcs.json`) |
| `modules/Addons/SslNavVisibility/` | PNLCS `modules/Addons/SslNavVisibility` | 1.0.0 (class `getVersion()`; no manifest) |
| `dist/*.zip` | packaged installs, versioned per release | — |

## Requirements

- PNLCS `>=1.36 <2` for the Linode module (declared by `modules/Servers/Linode/pnlcs.json`).
- PHP 8.4, the version PNLCS runs.
- The Linode module additionally requires the platform contracts `config@1`, `panel@1` and `retry@1`.
- The addon has no manifest; it runs inside the same PNLCS install.

## Install

### Linode server module

Extract `dist/linode-server-module-1.12.10.zip` into `modules/Servers`, enable **Linode (Akamai)** under Setup → Modules, then configure a server under Setup → Servers and set up the product. Full guide: [modules/Servers/Linode/README.md](modules/Servers/Linode/README.md).

### SSL Nav Visibility addon

Extract `dist/ssl-nav-visibility-addon.zip` into `modules/Addons` — the archive already contains the top-level `SslNavVisibility/` folder — then activate **SSL Nav Visibility** under Extensions (or Setup → Modules → Addons). Details: [modules/Addons/SslNavVisibility/README.md](modules/Addons/SslNavVisibility/README.md).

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

Each release gets a NEW versioned archive — existing ones are never overwritten. Entries use forward slashes and `.mimosa` is excluded so the archives extract correctly on Linux.

- **Linode module** (`dist/linode-server-module-<version>.zip`): built by the module's build script, packaging the git-tracked module files under a `Linode/` prefix.
- **SSL Nav Visibility addon** (`dist/ssl-nav-visibility-addon.zip`): packaged manually, top-level `SslNavVisibility/` folder.

## Verification and tests

- `php -l` is clean on all module and addon PHP files.
- `pnlcs.json` parses as valid JSON.
- ZIP entry names use forward slashes, so the archives extract correctly on Linux.
- The module test suite runs inside a PNLCS install (it needs the install's vendor autoload):

  ```
  cd modules/Servers/Linode
  ../../../vendor/bin/phpunit -c phpunit.xml
  ```