# SSL Nav Visibility (PNLCS addon)

Hides the **SSL** entry in the client-area navigation while SSL cannot be sold,
and shows it again once you have a configured SSL module and a sellable SSL
product. No core file is edited.

## Why

PNLCS always renders the SSL nav link and has no `ssl_enabled` setting or
`@if` around it. If you have not set up SSL, the link leads to an empty page
that still advertises the store. This addon watches what the shop can actually
sell and hides the link until then.

## Install

1. Extract this folder into `modules/Addons/SslNavVisibility` in your PNLCS
   install.
2. Open **Extensions** (or Setup → Modules → Addons) and activate
   **SSL Nav Visibility**.
3. Open its page to see the current state and change the mode.

The addon has no tables and no dependencies; activation is just a switch.

## Settings

| Setting | Default | Meaning |
|---|---|---|
| SSL navigation link | Automatic | `Automatic` hides unless the enabled requirements are met; `Always show` / `Always hide` override everything. |
| Require an active, configured SSL module | On | Hides while no SSL module is active or its required API fields are empty. |
| Require a sellable SSL product | On | Hides while no visible, non-retired, in-stock, priced SSL product exists in a visible product group. |

In **Automatic** mode the link is hidden when any enabled requirement fails.
With both requirements on (the default), the link appears only when SSL is
actually sellable.

## How it hides the link

The addon registers a callback on `ClientAreaHeadOutput` (in `hooks.php`) and
returns a small `<style>` block only when the decision is "hide". The selectors
are scoped to navigation containers and built from the real route path
(`/client/ssl`), so links elsewhere on the page - for example a certificate's
own page links - are not affected. The `.pn-nav-item:has(...)` rule also
collapses the empty wrapper on browsers that support `:has()`; older browsers
still hide the link itself.

The SSL page and routes remain reachable by URL, which is what you want for
customers who already own certificates; only the navigation entry is hidden.

## What it does not do

- It does not disable the SSL module, the store products or the SSL page.
- It does not touch the admin area.
- It does not hide SSL links that are not in navigation.

## Compatibility

Works with the core client layout and with themes that keep the SSL nav entry
(the GVPS theme does; the Flavor theme has no SSL entry to hide). Every check
is wrapped so a missing table or module can never break a client page.
