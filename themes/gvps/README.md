# GVPS Theme 2.0.3

A complete, Lagom-style client-area theme for **PNLCS 1.37.0**. Lagom by
RSStudio is the reference for structure and admin-customization philosophy;
this is an original implementation on PNLCS Blade conventions.

```json
// theme.json (core contract)
"requires": { "pnlcs": ">=1.37 <2" }
```

## What's inside

| Area | Files |
|---|---|
| Metadata + palette | `theme.json` (v2.0.3, 56 light tokens + dark subset, `legal` block) |
| Styles | `assets/css/theme.css` (token-driven, external; served at `/themes/gvps/assets/css/theme.css`) |
| Client shell | `views/client/layouts/app.blade.php` — topbar **and** sidebar modes, mobile drawer, appearance resolution |
| Auth | `login`, `register`, `forgot-password`, `reset-password`, `two-factor`, `verify-email`, `confirm-sensitive`, `enable-two-factor`, `invite` + `partials/theme-head`, `partials/brand` |
| Errors | `403`, `404`, `419`, `500`, `maintenance` |
| Legal | `views/legal/layout.blade.php`, `index.blade.php`, `document.blade.php` (reading layout; bodies come from core) |
| Public site | `views/sections/styles.blade.php` (design-spec palette) |
| P0 client pages | `services/index|show`, `invoices/index|show`, `tickets/index|create|show`, `account/profile|password|security`, `domains/index` |
| P1 client pages | cart (`index/configure/checkout/store`, currency-note), KB (`index/show`, categories in index), announcements (`index/show`), downloads, emails (`index/show`), funds (`index` including add-funds form), quotes (`index/show`), affiliate, SSL (`index/show/configure`), network-status, contact, domain-search and domain-pricing |

The P1 page views are theme overrides at the same relative paths as core. KB categories are rendered by the core index view; funds adds balance through its index form, so there is no separate category or add-funds view to override. The home/marketing view and `sv-*` server-module panels continue to use their existing core/theme composition (`.sv-panel/.sv-ph/.sv-dl/.sv-code` map onto the theme tokens).

## Design system

- **Palette (light):** nav/brand `#17243A`, accent `#2878E5`, page `#F4F7FB`,
  surface `#FFFFFF`, border `#E1E8F0`, text `#172033`, muted `#66758A`.
  Semantic: success `#16845B`, warning `#A96808`, danger `#C43D4B`,
  info `#2878C8`.
- **Palette (dark):** page `#101722`, surface `#182334`, border `#2A384C`,
  text `#E8EEF7`, muted `#A5B2C5`, accent `#78AEFF`.
- **Type:** Inter with system fallback; 12/13/14/16/20/24/30 scale;
  system monospace for IDs/IPs/codes.
- **Tokens:** 4–48px spacing, 6px controls / 8px cards / 12px features,
  pill badges, 1px borders + low-elevation shadows.
- **Accessibility:** skip link, visible focus rings, `aria-expanded` on the
  drawer button, Esc closes menus/drawer, `prefers-reduced-motion` respected,
  status text + icon (never colour-only), tables scroll horizontally on
  phones, RTL layouts keep working (`inset-inline-start`).

## Admin customization (GvpsThemeSettings addon)

The companion addon `modules/Addons/GvpsThemeSettings` stores bounded
settings and injects them through `ClientAreaHeadOutput`. The theme consumes
exactly this contract — and degrades gracefully to the defaults below when
the addon is absent or inactive:

| Setting | Effect |
|---|---|
| `nav_layout` (`topbar`\|`sidebar`) | `html[data-gvps-nav]` — grouped sidebar vs topbar; mobile drawer shared |
| `appearance_default` (`light`\|`dark`\|`system`) | `html[data-gvps-appearance-default]` (resolved by the layout script) |
| `allow_client_toggle` | `html[data-gvps-allow-toggle="1"\|"0"]` — hides/guards the toggle |
| `accent` (`blue #2878E5` default, `teal #0F8B8D`, `violet #6D5CE8`, `amber #C87918`) | CSS var `--gvps-accent` |
| `density` (`comfortable`\|`compact`) | `html[data-gvps-density]` |
| `font_preset` (`system`\|`inter`) | CSS var `--gvps-font-family` |
| `logo_url` | CSS var `--gvps-logo-url` (`url("...")`, materialised by the layout) |
| `favicon_url` | injected `<link rel="icon">` |

The appearance script runs in `<head>` before first paint: the client's own
`pnlcs_theme` cookie wins when toggling is allowed; otherwise the admin
default applies (system maps to the OS preference).

## Legal documents

`theme.json` declares the `legal` block for **en only**:

```json
"legal": {
  "locales": ["en"],
  "revised": "2026-08-30",
  "documents": {
    "terms":   { "en": ["Terms of Service", "…"] },
    "aup":     { "en": ["Acceptable Use Policy", "…"] },
    "privacy": { "en": ["Privacy Policy", "…"] },
    "cookies": { "en": ["Cookie Policy", "…"] },
    "refund":  { "en": ["Cancellation and Refund Policy", "…"] },
    "sla":     { "en": ["Service Level Agreement", "…"] },
    "dpa":     { "en": ["Data Processing Addendum", "…"] },
    "abuse":   { "en": ["Abuse and Copyright (DMCA) Policy", "…"] },
    "domain":  { "en": ["Domain Registration Agreement", "…"] }
  }
}
```

Only real legal text can be published — this theme does **not** invent
translations. The titles/descriptions above are the core PNLCS English
metadata for the nine non-Turkish-only documents. The Turkish statutory
documents (`kvkk`, `distance-sales`, `pre-information`, `yer-saglayici`)
stay core-only, which is correct: they are shown to everyone with Turkish
bodies.

**Open decision for the site owner:** whether to localize. To add a locale
(e.g. German), a translator supplies real text, then:

1. Add `"de"` to `legal.locales` and a `"de": [title, description]` entry
   per document in `theme.json`.
2. Add body views at `views/legal/de/<slug>.blade.php` (copy
   `views/legal/en/<slug>.blade.php` from core and translate — or write
   your own). Core falls back en↔tr when a body view is missing, but a
   declared locale should ship its bodies.
3. Update `legal.revised` (YYYY-MM-DD) when the text changes.

## Install

1. Copy `themes/gvps/` into a PNLCS 1.37+ installation (replacing the POC
   theme folder), or use the distributable `dist/gvps-theme-2.0.3.zip`.
2. Activate **GVPS** under Appearance; the `colors`/`dark_colors` tokens
   merge over the Starter preset automatically.
3. (Optional) Install the `GvpsThemeSettings` addon for the admin settings
   page. The theme works without it.

## Changelog

- **2.0.3** — Accessibility: billing-cycle radio inputs remain visually hidden but keyboard-focusable, and the selected cycle card shows a visible focus ring via `:focus-within`.
- **2.0.2** — Add P1 client-area overrides for cart/store/configure/checkout, knowledge base, announcements, downloads, emails, funds, quotes, affiliate, SSL, network status, contact, domain search and domain pricing. Tables now use responsive scroll wrappers and scoped column headers; new CSS lives in `assets/css/theme.css`.
- **2.0.1** — Fix: the appearance resolver now runs after
  `ClientAreaHeadOutput` (in `layouts/app.blade.php` and, via the new
  `auth/partials/appearance-resolver` include, on every standalone auth
  page), so `data-gvps-appearance-default` / `data-gvps-allow-toggle` from
  the GvpsThemeSettings addon are actually honoured before first paint.
  Found by Wave 3 verification.
- **2.0.0** — Full rebuild: design-spec token palette, externalised
  `theme.css`, topbar/sidebar client shell with mobile drawer, complete
  auth set, all error pages, legal reading layout, P0 client pages,
  `legal` block (en), `requires pnlcs >=1.37 <2`.
- **1.0.0** — Proof-of-concept (login/register, topbar shell, 404/500).
