# GVPS for PNLCS

This is a repo containing themes + plugins for the open source alternative project to whmcs pnlcs
Designed By Storm Moran

Three drop-in products for [PNLCS](https://pnlcs.com), the open-source WHMCS
alternative:

1. **GVPS theme** — a full theme with a shadcn-style component language and
   GitHub-flavored colors (light and dark).
2. **Linode (Akamai) server module** — sell and provision Linode instances
   from PNLCS.
3. **SSL Nav Visibility addon** — hides the SSL entry in the client navigation
   while SSL is not set up for sale.

The folders mirror a PNLCS install, so each one can be copied straight in.
Packaged ZIPs are in `dist/`.

```
themes/gvps/                        → PNLCS themes/gvps
modules/Servers/Linode/             → PNLCS modules/Servers/Linode
modules/Addons/SslNavVisibility/    → PNLCS modules/Addons/SslNavVisibility
prototypes/gvps-theme.html          → standalone design preview (open in a browser)
dist/gvps-theme.zip                 → upload under Setup → Appearance
dist/linode-server-module.zip       → extract into modules/Servers
dist/ssl-nav-visibility-addon.zip   → extract into modules/Addons
```

Built against PNLCS **1.36.0** (Laravel 13, PHP 8.4, Blade, Tailwind 4).

---

## The GVPS theme

### Design

- **shadcn structure**: hairline 1px borders, 6/8/12px radii, layered subtle
  shadows, pill badges, 3px focus rings, muted secondary text, generous
  spacing.
- **GitHub Primer palette**: `#ffffff`/`#f6f8fa` surfaces on `#0d1117`/
  `#161b22` in dark, `#d0d7de` borders, `#1f2328`/`#e6edf3` text,
  `#0969da` links and focus, `#2da44e` primary actions, `#cf222e` danger,
  `#9a6700` warning.
- **Inter** typography (already PNLCS's font), tight heading tracking.

### What it covers

| Area | How |
|---|---|
| Marketing site | Full restyle of `sections/styles.blade.php` (hero, nav, plans, VPS, stats, FAQ, testimonials, CTA, footer) |
| Client area | `client/layouts/app.blade.php` shell plus every component class the client views use (cards, tables, forms, badges, alerts, stats, checkout, tickets, product cards) |
| Auth | Login and register rebuilt; shared `auth/partials/theme-head` design system for the remaining sign-in pages |
| Errors | 404 and 500 pages |
| Dark mode | Complete GitHub-dark palette for every layer |

The admin area is not overridden (140 upstream views change often); it picks
up the theme's shared color tokens.

### Install

**ZIP (recommended):** Setup → Appearance → upload `dist/gvps-theme.zip`,
then activate **GVPS**.

**Manual:** copy `themes/gvps` into `PNLCS/themes/gvps`, then activate it.

Set a custom logo and favicon under Setup → Appearance if you want your own
branding on top. Dark mode is toggled in the same screen (`dark_mode_enabled`);
the theme ships both palettes.

### Notes

- A theme override replaces the upstream view file. If PNLCS updates
  `sections/styles.blade.php` or the client layout, compare with the new core
  version (Setup → Updates lists replaced views).
- `theme.json` carries the full 56-token set, so switching presets in the
  color editor starts from the GVPS palette rather than the default blue.

---

## The Linode server module

Full documentation: [modules/Servers/Linode/README.md](modules/Servers/Linode/README.md).

Highlights:

- Create, suspend (shutdown), unsuspend (boot), terminate, resize and reset
  the root password through the Linode API v4.
- Idempotent create: retries never buy a second instance.
- Paginated usage sync: disk limit, specs, IP and status per service.
- Live catalog drop-downs (regions, types, images) in the product form, with a
  cached catalog and graceful fallback to text ids.
- Product, service and admin panels, plus a client-area instance card.
- API token stored in the server record's encrypted `access_hash` column.
- Test suite with every HTTP call faked: no token needed.

### Install

1. Extract `dist/linode-server-module.zip` so you have
   `modules/Servers/Linode`.
2. Setup → Modules → enable **Linode (Akamai)**.
3. Setup → Servers → new server of type Linode; paste your Linode Personal
   Access Token into the API token field.
4. Create a product with server type Linode and choose region, type and image
   in the Linode card.

---

## The SSL Nav Visibility addon

Full documentation: [modules/Addons/SslNavVisibility/README.md](modules/Addons/SslNavVisibility/README.md).

PNLCS always renders the SSL nav link and has no `ssl_enabled` setting, so an
unconfigured SSL page dangles in the customer navigation. The addon registers
a `ClientAreaHeadOutput` hook and injects a scoped stylesheet while SSL is not
sellable:

- **Automatic** (default): hidden unless an SSL module is active with its API
  credentials set, and a visible, in-stock, priced SSL product exists.
- **Always show** / **Always hide** override the automatic decision.
- The admin page shows each condition, the effective state and the reason.

It only hides navigation entries (the SSL page stays reachable by URL) and
never touches core files or the admin area.

### Install

1. Extract `dist/ssl-nav-visibility-addon.zip` so you have
   `modules/Addons/SslNavVisibility`.
2. Extensions → activate **SSL Nav Visibility**.

---

## Verification done here

- Module and addon PHP files lint clean (`php -l`).
- `theme.json` and `pnlcs.json` parse as valid JSON.
- Blade directive balance checked across all theme overrides.
- ZIPs use forward-slash entry names so they extract correctly on Linux.
- The module test suite and a live PNLCS install were not run in this
  environment; run `phpunit -c phpunit.xml` from the module folder and open
  `prototypes/gvps-theme.html` for the visual check.
