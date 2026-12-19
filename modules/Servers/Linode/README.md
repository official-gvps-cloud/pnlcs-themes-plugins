# Linode (Akamai) server module for PNLCS

Sell and provision Linode compute instances from PNLCS: create, suspend, unsuspend, terminate, resize, reset the root password, power control and backup snapshots from the service pages, plus usage metrics and a client-area instance card. The module is built on the PNLCS module platform: the server form, credentials, product card, panels and usage tiles are declared by the module itself, so nothing in the PNLCS core is edited.

Version 1.1.12 · Author GVPS · Requires PNLCS 1.36-1.x · PHP 8.4

## Contents

- [Requirements](#requirements)
- [Install](#install)
- [Linode API token](#linode-api-token)
- [Product settings](#product-settings)
- [What the module does](#what-the-module-does)
- [Whitelabel](#whitelabel)
- [Retries and errors](#retries-and-errors)
- [Usage tiles](#usage-tiles)
- [Transfer overage and usage](#transfer-overage-and-usage)
- [Billing caveat](#billing-caveat)
- [Service pages](#service-pages)
- [Tests](#tests)
- [Version and changelog](#version-and-changelog)

## Requirements

- PNLCS 1.36 or later, below 2.0.
- PHP 8.4.
- A Linode account and a Linode Personal Access Token.
- No `composer install`: the module uses Laravel's HTTP client and the classes PNLCS already ships.

## Install

### ZIP

1. Take `dist/linode-server-module-1.1.12.zip` from the repository.
2. Extract it into `modules/Servers/`. The entries are prefixed `Linode/`, so the files land in `modules/Servers/Linode`.
3. Open **Setup → Modules**: *Linode (Akamai)* appears under Servers, marked **Third-party**. Switch it on.

### Manual

Copy this folder to `modules/Servers/Linode` in your PNLCS install, then enable it under **Setup → Modules** as above.

### Server setup

Open **Setup → Servers → New server**:

- **Type**: Linode. The hostname fills itself with `api.linode.com` (the `AdminAreaFooterOutput` hook in `hooks.php`, only while the field is empty), and the port with `443` from the manifest. PNLCS's generic default is `8443`; this module overrides it because the Linode API is HTTPS on 443.
- **Linode API Token**: the only credential. PNLCS stores it encrypted in `access_hash` and refuses to save an active Linode server without one. The password field is not used by this API.
- **Linode** block on the same form: the defaults used when a product or order does not choose: default region, default instance type, default image (`linode/ubuntu24.04`; image ids use a dot in the version) and resize migration style.
- Save, then run the connection test to confirm the token works.

### Product setup

Create a product under **Products → New product**:

- **Server type**: Linode (choose the server or server group).
- **Package**: pick the Linode plan (instance type). The drop-down lists your Linode account's plans live, with specs and price. This is PNLCS's own Package field, so upgrades, downgrades and account import work.
- In the **Linode** card pick the region and image. The drop-downs come live from your Linode account once a server is saved.
- Set pricing and save.

## Linode API token

Create it in [Linode Cloud Manager](https://cloud.linode.com) → *Profile* → *API Tokens* → *Create a Personal Access Token*.

| Scope | Access | Why |
|---|---|---|
| Linodes | Read/Write | Create, boot, shut down, delete, resize, reset password, rebuild, snapshots |
| Account | Read only | Connection test |
| Events | Read only | The recent-activity panel on the customer's page (optional: without it the panel is empty) |
| Images | Read only | Image list in the product form |

The token is stored in the server record's `access_hash` column, which PNLCS encrypts at rest. It is never written to logs or invoices. Logged request payloads drop `root_pass`, `authorized_keys` and `authorized_users`, and redact `metadata.user_data`.

## Product settings

The plan is PNLCS's Package field (`package_name`). It is not stored in the Linode card's `config_options`. The card stores the rest in the product's `config_options`:

| Key | Meaning |
|---|---|
| `linode_region` | Region id, e.g. `us-east` |
| `linode_type` | Instance type id, e.g. `g6-standard-2` (used when the Package field is empty) |
| `linode_image` | Image id, e.g. `linode/ubuntu24.04` |
| `linode_firewall_id` | Linode Cloud Firewall id |
| `linode_swap_size` | Swap size in MB |
| `linode_backups` | `1` to enable Linode backups |
| `linode_private_ip` | `1` to assign a private IPv4 |
| `linode_ssh_keys` | SSH public keys, one per line |
| `linode_user_data` | Cloud-init user data |
| `linode_images` | Operating systems allowed at checkout and reinstall (empty = all deployable) |
| `linode_overage_enabled` | `1` to charge transfer overage |
| `linode_egress_cost_gb` | Linode egress cost per GB |
| `linode_egress_markup_gb` | Your markup per GB |

Defaults for region, type and image can also be set per server; a product value wins over a server default.

### Letting the customer choose

Create ordinary configurable options on the product with these option keys (the part before `|` in the option name):

- `linode_region` (choices like `us-east|Newark, NJ`)
- `linode_type` (choices like `g6-standard-2|Linode 4 GB`)
- `linode_image` (choices like `linode/ubuntu24.04|Ubuntu 24.04`)
- `linode_backups` (`0|No backups`, `1|Enable backups` - price it)
- `linode_private_ip` (`0|No private IP`, `1|Private IPv4`)

The customer's choice wins over the product setting and the Package field.

### The customer order form

The Linode card on the product page has a **Customer order form** section. Ticking a box creates the PNLCS field for you (unticking removes it and its answers):

- Configurable options: **region** and **operating system**, each as a checkbox list of what the admin allows.
- Product questions: **hostname**, **root password**, **SSH keys** and **cloud-init user data**.

Backups and private IPv4 have one control each above that section - **Off**, **On by default**, or **Customer chooses at checkout** (with the backups price). "Chooses" creates the checkout option; the other two hide it and the product default decides. There is no second checkbox for the same feature.

The region list is the restriction: the checklist on the product page sets exactly which regions the customer may choose from (none selected = every region Linode says can run the product's plan). **Select all available** ticks every plan-available region without picking ones Linode marks as unavailable. Each product sells one plan, so this is the per-plan region restriction. Regions that cannot host the plan are marked and disabled in the list using Linode's own availability data, and a removed region is hidden from the order form while services that already bought it keep their record.

On the configure page the Region dropdown is replaced by an interactive world map (Natural Earth coastlines, inlined with no external requests), placed first in the configure step. Click a marker to select the region; grouped metros open a short list to disambiguate, and the search box, keyboard arrows and zoom controls are secondary aids. The map drives the native PNLCS select, so the order summary, validation, billing-cycle prices and cart submission are unchanged. Backups and Private IPv4 sit side by side as option tiles below the map. Store links like `?vps_region=<sub-option id>` still preselect the region, and without JavaScript the native dropdown remains.

The operating-system list works the same way: the multi-select sets which images the customer may order or reinstall (none selected = every deployable image). Deprecated images, Linode's public Kubernetes/LKE images and the account's own private images are never offered - a private image can hold another customer's or the operator's data - and a deprecated image saved earlier is dropped the next time the product is saved.

Turn off **Show domain options** on VPS products so the native form also works without JavaScript. Enable the **Hostname** order question for server naming. Details uses the product's configured questions and the original PNLCS inputs.

The OS cards keep the original **Operating system** select for pricing and submission. Link only one OS option group per product. Check **Setup → Configurable Options** for duplicates. **+ Sub** sets per-cycle prices for new choices. Module-generated OS choices start at zero.

The **Store URL** field on the Linode card edits the product's slug - the segment after `/client/store/configure/`. PNLCS derives it from the product name and has no admin field for it, so a renamed product can keep an old URL. The value is sanitized and made unique (`-2`, `-3`, ...) when another product already uses it, and old links stop working when it changes.

The order answers are read when the instance is built: a supplied root password (at least 10 characters with letters and numbers) is used instead of a generated one, SSH keys are installed with the product's, backups and private IPv4 follow the customer's choice, and the hostname wins over the service domain. The plain-text password answer is deleted once the password is stored encrypted on the service.

## What the module does

| PNLCS action | Linode API |
|---|---|
| Create | `POST /v4/linode/instances` (the customer's checkout choices are applied; the root password is stored encrypted on the service) |
| Suspend | `POST /v4/linode/instances/{id}/shutdown` |
| Unsuspend | `POST /v4/linode/instances/{id}/boot` |
| Terminate | `DELETE /v4/linode/instances/{id}` |
| Change password | `POST /v4/linode/instances/{id}/password` |
| Change package | `POST /v4/linode/instances/{id}/resize` |
| Usage update | `GET /v4/linode/instances` + `GET /v4/linode/instances/{id}/transfer` |
| Connection test | `GET /v4/account` |
| Staff/customer buttons | `POST .../{id}/boot`, `/shutdown`, `/reboot`, `POST .../{id}/backups`, `POST .../{id}/backups/{backup_id}/restore`, `POST .../{id}/rebuild`, `PUT /v4/linode/instances/{id}` (rename), `POST .../{id}/password`, `GET /v4/linode/instances/{id}` (status refresh) |
| Reverse DNS | `PUT /v4/networking/ips/{address}` |
| Recent activity | `GET /v4/account/events` |

Create is idempotent: a service that already has a Linode id is never provisioned twice, and a create request with an ambiguous outcome is reconciled by its tag before another `POST` is sent, so PNLCS's retry queue is safe.

### Hostname

A service with a hostname names its instance with it (cleaned up to the provider's label rules: it starts with a letter, ends with a letter or digit, and never has two of `-`, `_` or `.` in a row). Without one the module names the instance `{brand-slug}-{service id}` (for example `gvps-42`) - never the provider's own `linode<id>` name, because the customer sees this name. The service takes the instance's name, so the service lists and the client's service page have one to show.

## Whitelabel

The customer card and the module's emails use the **Customer-facing brand** from the server settings (Setup → Servers). Left empty, it uses the shop's company name, so customers see your brand rather than the upstream provider.

What is kept out of the customer area: the provider's name in the card and mail copy, its Cloud Manager link, its image and plan ids (shown as catalog labels, and the reinstall form posts opaque tokens), its `linode<id>` instance names, and the provider name in its own API error text. The staff and admin screens still say Linode on purpose - that is the operator's information.

What cannot be whitelabelled: the IP addresses are the provider's, so whois and reverse DNS still point at the upstream network.

Each instance is tagged with the server's **Instance tag prefix** and the service id. An empty prefix uses the brand slug (`gvps-42`). Snapshots are labelled with the brand slug too, and a provider-default reverse DNS is shown to the customer as "default" rather than printed.

## Retries and errors

A refusal from Linode is classified for the retry queue:

| Outcome | Queue behaviour |
|---|---|
| Linode unreachable, 5xx, rate limit (429) | queued for automatic retry (`RATE_LIMIT` honours `Retry-After`) |
| Bad image / region / type / label / password (`INVALID_IMAGE`, …) | **fails once** with a staff alert — retrying cannot fix a wrong id |

Every API action is written to **Setup → Logs → Module** (request payloads have the generated password and SSH keys removed).

## Usage tiles

The service page shows live tiles fed by PNLCS's usage endpoint (`livePayload` → `snapshot()`):

- **CPU**: percent, the latest reading of the `/stats` `cpu` series, with a limit of 100.
- **Network in / out**: kbit/s, the latest `netv4` and `netv6` readings summed and divided by 1000 (Linode reports bits/s; the platform stores whole numbers).
- **Disk I/O (blocks/min)** and **Swap I/O (blocks/min)**: the latest readings of the `/stats` `io.io` and `io.swap` series. Linode reports these as a block rate per second; PNLCS stores usage as whole numbers, so the rate is converted to blocks per minute before rounding - a sub-1 block/s average (the docs example is 0.19) would otherwise truncate to 0 and the tile would show nothing. Linode reports disk activity as a rate, never filesystem space in use, so there is deliberately no "disk used" number; the plan's disk allocation is listed as the allowance in the usage card. The unit sits in the tile label because the strip renders these metrics as bare counters.
- **Monthly transfer**: from `/transfer` (used bytes, quota in GB; the plan's included transfer is the quota when the account pools it). The hourly poll keeps the prorated allowance in the services table.

Every declared metric is returned even when Linode has no reading. A newly created instance has no readings for about 15 minutes, and the tiles show "—" until then. Swap I/O at `0` is a real reading (swap not in use), not a missing one.

The hourly poll (`pnlcs:usage-polling`) feeds the transfer and billing columns and the staff strip; the live endpoint feeds the tiles each time the page opens. Because the module declares a usage provider, PNLCS calls `snapshot()` per active service instead of `usageUpdate()` — so the record sync (status, addresses, specs, disk limit), the activity/snapshot/catalog cache warm and the transfer-overage billing ride along in `snapshot()`, guarded to once an hour per service. A response without an `io` series leaves a warning in the log (`Linode stats response has no io series`) rather than two permanently blank tiles.

## Transfer overage and usage

Each Linode plan includes a monthly transfer allowance. The module reports the instance's transfer usage and allowance on every hourly poll (the `bw_usage`/`bw_limit` columns, in MB) and can charge the customer for what goes over it:

- The Linode card on the product page has a **Transfer overage** control: enable it, enter Linode's egress cost per GB for the region(s) you sell (see Linode's pricing page - the API does not expose the regional rates) and your own markup. The customer is charged the sum per GB.
- PNLCS's own overage column holds a per-MB rate in `decimal(10,4)`, so it cannot express rates like $0.005/GB (the minimum is $0.1024/GB). The module therefore raises ordinary PNLCS billable charges (`BillableItem`) from the poll: once the unbilled overage reaches $5 (`OVERAGE_BILL_THRESHOLD`), and the remainder when the monthly allowance resets. PNLCS invoices them like any one-off charge.
- If you also enable PNLCS's built-in overage, the customer is billed twice - the product card warns when it is on and has a **Turn off PNLCS's built-in overage** checkbox, the only place to switch it off (PNLCS has no screen for it).
- Disk overage does not apply: Linode reports the disk allocation, not the disk actually in use.

The customer's card shows transfer used against the allowance, the GB over it, a usage bar and the plan's allowances (vCPU, RAM, disk, transfer); CPU is live in the resource strip. Linode's API does not report memory or disk in use, so those are shown as the plan's allowance.

## Billing caveat

Linode bills an instance while it exists, even when it is powered off. **Suspend** stops the server but does not stop Linode's charge; **terminate** is what frees the resources. If you suspend for non-payment, terminate after your retention period.

## Service pages

### Staff page

A Linode instance card (status, region, plan, image, public and private IPs, created, Cloud Manager link) plus boot/shutdown/reboot/snapshot and status-refresh buttons in Module Actions.

### Client page

PNLCS's own panel design (`sv-*` classes, like the Panelica hosting page):

- **Overview**: the **Server** card (hostname, instance id, username, region, image, specs, transfer allowance, created date, and power/refresh actions plus a direct **Reset root password** shortcut) sits beside **Usage & billing** (transfer used/left, allowance bar with an 80/90/100% warning, the plan's allowances), followed by **Plan & add-ons** and the 24-hour **Resource activity** graphs. PNLCS's own Monthly transfer metric and stat tiles are folded into a summary row below and rewritten from the same live byte reading; transfer is formatted once across KB, MB, GB and TB.
- **Sub-pages**: each section is its own page via `?vps_section=...` on the same service page, with a back link: **Overview**, **Web console** (root SSH through phpseclib3, commands run one at a time with working-directory persistence, no interactive full-screen programs), **Access & DNS** (one address table with a copy button, prefix/mask and gateway per address, and grouped per-IP reverse DNS), **Snapshots & Backups** (every backup on file - automatic and manual - with a picker to restore any available one; a snapshot in progress freezes the card's actions), **Recent activity** (with an empty state; refreshed hourly by the poll and right after a power, snapshot, restore or resize action) and **Settings** (hostname, root password, rescue mode and reinstall with one card per OS family, its real distro logo and an inline version dropdown, newest version first; only the chosen card's select is enabled, and without JavaScript the installed image's family stays selectable).
- A root password reset on a running server shuts it down, waits until the provider reports it offline, changes the password, then restarts it unless the customer unticked the restart box. A server that was already off stays off.
- The Upgrade / Downgrade page keeps **Backups** and **Private IPv4** but hides **Region** and **Operating system** in both the current-plan and destination-plan forms; the hidden fields still submit their existing values so the platform does not treat them as removed. OS changes stay under Reinstall.
- The cards use themed icon chips, with 22px spacing between stacked cards.
- The server record's hostname and address are hidden via `servicePageHides()` - they are the Linode API endpoint, `api.linode.com`, not the customer's machine. The instance's own details are shown instead.
- There is no "Open in Linode" link for customers: Cloud Manager belongs to the operator's Linode account, not theirs.
- A stale recorded status (for example "provisioning" long after the instance is up) hides status-dependent buttons; **Refresh status** re-reads the instance and stores what Linode reports.
- On activation the customer receives a **`Your {brand} server is ready!`** email with the IP addresses, plan, region, image, root password and a link to the service page - PNLCS's own welcome mail cannot carry these (it prints the API host as the panel URL). A reinstall mails the new root password the same way (`Your {brand} server was reinstalled`).

## Tests

From inside a PNLCS install:

```bash
cd modules/Servers/Linode
../../../vendor/bin/phpunit -c phpunit.xml
```

The suite has about 157 test methods. `phpunit.xml` bootstraps the PNLCS install's `vendor/autoload.php`, sets `APP_ENV=testing` and an in-memory SQLite database, and every HTTP call is faked, so no API token is needed.

## Version and changelog

**1.1.12**

- Tell customers how to keep working in rescue mode: the console explanation, the Settings rescue block and the rescue email now point to connecting from their own computer with an SSH client such as Termius (https://termius.com/, recommended) or PuTTY, as root with their root password.

**1.1.11**

- Recognise rescue mode on servers booted into rescue before the stored flag existed: when `linode_rescue_mode` is missing, the module log's latest boot-changing action decides, and the flag is saved on first read. This brings back the rescue banner, console explanation and **Reboot to normal system** action for those services. Suspending or unsuspending also clears the rescue flag.

**1.1.10**

- Show a rescue-mode banner across every customer tab with a **Reboot to normal system** action, replace the unavailable web console with an explanation while rescue mode is active, and email the customer instructions for leaving rescue mode. A normal reboot, shutdown, rebuild or restore clears rescue mode.
- Move **Next Due Date / Renew now** and **Auto Renew** from the core service details list into the service hero, styled for the active theme.
- Widen PNLCS's `upgrades.original_value` and `new_value` columns to text through a module migration, so option upgrades with several Linode options (Backups, Private IPv4, Region and OS) save without a SQL truncation error.

**1.1.8**

- Make every service-panel button compact and consistent across all tabs: 34px controls (12.5px text, 6px 12px padding) and 28px inline Copy buttons, including Save, Reset root password, Change plan / add-ons, quick actions and console Connect.

**1.1.7**

- Redesign the customer overview as a cloud-console dashboard: instance header with a facts grid and uniform two-column quick actions, a compact live Monthly transfer strip, a full-width Resource activity card, then Usage & billing and Plan & add-ons side by side.
- Hide the duplicate core resource counter tiles; the core Monthly transfer reading remains live and matches the panel's Transfer used figure.
- Replace large pill navigation with compact underline tabs, and shrink the Back to server and console Connect controls.

**1.1.6**

- Customer service page with tabbed sections (Overview, Web console, Access & DNS, Snapshots & Backups, Recent activity, Settings): matching live transfer readings in KB/MB/GB/TB, a shortcut to the root-password reset from Overview, rescue mode and Backups/Private IPv4 status.
- Root-password reset on a running server shuts it down, waits for the provider to report it offline, resets it and restarts it unless the customer opts out.
- Upgrade / Downgrade keeps Backups and Private IPv4 but hides Region and Operating system in both forms while still posting the current values; OS changes stay under Reinstall.
- Apply Backups and Private IPv4 selection changes to the instance when a package or option changes.

**1.1.5**

- Cluster markers on the configure map show only the number of locations (for example "2 locations") instead of a continent or city name.

**1.1.4**

- Hide Linode region codes (for example `jp-tyo-3`) from the client map list, cluster menu, screen-reader labels and order summary; the codes remain internal for marker placement and search.

**1.1.3**

- Replace the Linode configure page Region dropdown with an interactive world map picker: clickable markers for every region Linode offers for the plan, clustered markers with a disambiguation menu for nearby metros, accent-insensitive search, keyboard navigation and zoom/pan. It drives the existing native select, so summary, validation, pricing, store preselection and cart are unchanged; the native dropdown remains without JavaScript. The map is placed first, with Backups and Private IPv4 as side-by-side option tiles below it.
- Add **Select all available** to the product's region restriction list and disable regions Linode reports as unavailable for the plan.
- Remove the location dropdown from store cards now that the configure page offers the map; card links keep the default region.

**1.1.2**

- Enter inbound speed in Gbps on the product page. Leave it blank for the catalogue speed or the 40 Gbps default. A legacy entry of `40` is interpreted as 40 Gbps; other legacy values convert from Mbps. To advertise a literal 40 Mbps, enter `0.04` Gbps.
- Reflow product settings on narrow screens and wrap the Store URL preview inside its own field.

**1.1.1**

- On `/client/store`, display the configured package's RAM, CPU, SSD, monthly transfer and network speeds. The public plan catalogue is cached for ten minutes with a seven-day fallback. Set inbound Mbps on the product to override the catalogue or 40 Gbps default. Location, backups and private IPv4 selectors use visible product choices and pass selections to Configure.
- Open any OS version dropdown to activate its card. Changing versions updates the summary and original OS option, including when returning to a previously selected version.
- Show VPS details instead of domain purchasing. Mask the root password, check its format and show the hostname on Review. SSH keys, passwords and cloud-init content stay out of the summary.

**1.1.0**

- Linode store orders now use Configure (billing, options and add-ons), Details (domain, order questions and notes when present), and Review. Back and completed steps preserve choices. The final Add to Cart uses the original form and pricing. With JavaScript disabled or an unsupported layout, the standard form remains available.

**1.0.1**

- Harden the visually hidden `.linode-os-original` checkout select with `!important` dimensions, clipping and `clip-path` so theme and core form-control rules (such as the Cloudzy client styles) cannot expand it to the full form width and cause horizontal overflow on `/client/store/configure/:id`.

**1.0.0**

- Initial 1.0.0 release: Linode (Akamai) server module on the PNLCS module platform — create, suspend, unsuspend, terminate, resize, password reset, power control, snapshots/restore/reinstall, reverse DNS and recent activity.
- Live catalog drop-downs, whitelabel customer card and emails, idempotent provisioning with retry classification, and encrypted API token storage.
- Usage tiles for CPU, network in/out, Disk I/O and Swap I/O (blocks/min) and monthly transfer, with transfer-overage billing.
- Checkout order form integration: region and OS configurable options as OS cards, hostname/root password/SSH keys/cloud-init questions, backups and private IPv4 controls, and Store URL editing.
