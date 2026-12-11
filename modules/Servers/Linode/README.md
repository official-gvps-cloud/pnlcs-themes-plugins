# Linode (Akamai) server module for PNLCS

Sell and provision Linode compute instances from PNLCS: create, suspend,
unsuspend, terminate, resize, reset the root password, power control and
backup snapshots from the service pages, usage metrics, and a client-area
instance card.

Requires **PNLCS >= 1.36** and PHP 8.4 (the versions PNLCS itself runs on).
Built on the PNLCS module platform: the server form, server defaults,
credentials, panels and usage tiles are all declared by the module — nothing
is edited in the core.

## Install

1. Copy this folder to `modules/Servers/Linode` in your PNLCS install.
2. Open **Setup → Modules**: *Linode (Akamai)* appears under Servers, marked
   **Third-party**. Switch it on.
3. Open **Setup → Servers → New server**:
   - **Type**: Linode — the hostname fills itself with `api.linode.com` and
     the port with `443` (the Linode API is HTTPS on 443; PNLCS's generic
     default is 8443, and this module overrides it).
   - **Linode API Token**: your Linode **Personal Access Token** (the only
     credential; PNLCS refuses to save an active Linode server without one).
   - **Linode block** on the same form: the defaults used when a product or
     order does not choose — default region, default instance type, default
     image (`linode/ubuntu24.04`: image ids use a **dot** in the version,
     never a dash) and the resize migration style.
   - Save, then use the module's test action to confirm the token works.
4. Create a product under **Products → New product**:
   - **Server type**: Linode (choose the server or server group)
   - **Package**: pick the Linode plan (instance type) — the drop-down lists
     your Linode account's plans live, with specs and price. This is PNLCS's
     own Package field, so upgrades/downgrades and account import work.
   - In the **Linode** card pick the region and image. The drop-downs come
     live from your Linode account once a server is saved.
   - Set pricing and save.

No `composer install` is needed: the module uses Laravel's HTTP client and the
classes PNLCS already ships.

## Linode API token

Create it in [Linode Cloud Manager](https://cloud.linode.com) → *Profile* →
*API Tokens* → *Create a Personal Access Token*.

The token is stored in the server record's `access_hash` column, which PNLCS
encrypts at rest. It is never written to logs or invoices. Scopes:

| Scope | Access | Why |
|---|---|---|
| Linodes | Read/Write | Create, boot, shut down, delete, resize, reset password, snapshots |
| Account | Read only | Connection test |
| Events | Read only | The recent-activity panel on the customer's page (optional: without it the panel is empty) |
| Images | Read only | Image list in the product form (only if you use it) |

## Product settings

The **plan** is PNLCS's `package_name` (the Package field). The Linode card
stores the rest in the product's `config_options`:

| Key | Meaning |
|---|---|
| `package_name` | Instance type id, e.g. `g6-standard-2` (the Package field) |
| `linode_region` | Region id, e.g. `us-east` |
| `linode_image` | Image id, e.g. `linode/ubuntu24.04` |
| `linode_backups` | `1` to enable Linode backups |
| `linode_private_ip` | `1` to assign a private IPv4 |
| `linode_ssh_keys` | SSH public keys, one per line |
| `linode_user_data` | Cloud-init user data |
| `linode_firewall_id` | Linode Cloud Firewall id |
| `linode_swap_size` | Swap size in MB |
| `linode_images` | Operating systems allowed at checkout and reinstall (empty = all deployable) |

Defaults for region, type and image can also be set per server; a product
value wins over a server default.

### Letting the customer choose

Create ordinary configurable options on the product with these option keys
(the part before `|` in the option name):

- `linode_region` (choices like `us-east|Newark, NJ`)
- `linode_type` (choices like `g6-standard-2|Linode 4 GB`)
- `linode_image` (choices like `linode/ubuntu24.04|Ubuntu 24.04`)
- `linode_backups` (`0|No backups`, `1|Enable backups` - price it)
- `linode_private_ip` (`0|No private IP`, `1|Private IPv4`)

The customer's choice wins over the product setting and the Package field.
Quantity-style options are ignored for these keys.

### The customer order form

The Linode card on the product page has a **Customer order form** section.
Ticking a box creates the PNLCS field for you (unticking removes it):

- Configurable options: **region** and **operating system**, each as a
  checkbox list of what the admin allows.
- Product questions: **hostname**, **root password**, **SSH keys** and
  **cloud-init user data**.

Backups and private IPv4 have one control each above that section - **Off**,
**On by default**, or **Customer chooses at checkout** (with the backups
price). "Chooses" creates the checkout option; the other two hide it and the
product default decides. There is no second checkbox for the same feature.

The region list is the restriction: the multi-select on the product page sets
exactly which regions the customer may choose from (none selected = every
region Linode says can run the product's plan). Each product sells one plan, so
this is the per-plan region restriction. Regions that cannot host the plan are
marked in the list using Linode's own availability data, and a removed region
is hidden from the order form while services that already bought it keep their
record.

The operating-system list works the same way: the multi-select sets which
images the customer may order or reinstall (none selected = every deployable
image). Deprecated images and Linode's public Kubernetes/LKE images are never
offered, and a deprecated image saved earlier is dropped the next time the
product is saved.

The order answers are read when the instance is built: a supplied root
password (at least 10 characters with letters and numbers) is used instead of
a generated one, SSH keys are installed with the product's, backups and
private IPv4 follow the customer's choice, and the hostname wins over the
service domain. The plain-text password answer is deleted once the password is
stored encrypted on the service.

## What the module does

| PNLCS action | Linode API |
|---|---|
| Create | `POST /v4/linode/instances` (the customer's checkout choices are applied; the root password is stored encrypted on the service) |
| Suspend | `POST /v4/linode/instances/{id}/shutdown` |
| Unsuspend | `POST /v4/linode/instances/{id}/boot` |
| Terminate | `DELETE /v4/linode/instances/{id}` |
| Change password | `POST /v4/linode/instances/{id}/password` |
| Change package | `POST /v4/linode/instances/{id}/resize` |
| Usage update | `GET /v4/linode/instances` + per-instance transfer (disk limit, specs, IP, status, bandwidth quota/usage) |
| Connection test | `GET /v4/account` |
| Staff/customer buttons | boot, shutdown, reboot, snapshot, restore snapshot, reinstall, rename, root password, status refresh |

Create is idempotent: a service that already has a Linode id is never
provisioned twice, so PNLCS's retry queue is safe.

### Hostname

A service with a hostname names its instance with it (cleaned up to the
provider's label rules: it starts with a letter, ends with a letter or digit,
and never has two of `-`, `_`, `.` in a row). Without one the module names the
instance `{brand-slug}-{service id}` (for example `gvps-42`) - never the
provider's own `linode<id>` name, because the customer sees this name. The
service takes the instance's name, so the service lists and the client's
service page have one to show.

## Whitelabel

The customer card and the module's emails use the **Customer-facing brand**
from the server settings (Setup → Servers). Left empty, it uses the shop's
company name, so customers see your brand rather than the upstream provider.

What is kept out of the customer area: the provider's name in the card and
mail copy, its Cloud Manager link, its image and plan ids (shown as catalog
labels, and the reinstall form posts opaque tokens), its `linode<id>`
instance names, and the provider name in its own API error text. The staff
and admin screens still say Linode on purpose - that is the operator's
information.

What cannot be whitelabelled: the IP addresses are the provider's, so whois
and reverse DNS still point at the upstream network.

Each instance is tagged with the server's **Instance tag prefix** and the
service id. An empty prefix uses the brand slug (`gvps-42`); the old
`pnlcs-service-` is just one possible explicit value. Snapshots are labelled
with the brand slug too, and a provider-default reverse DNS is shown to the
customer as "default" rather than printed.

### Retries and errors

A refusal from Linode is classified for the retry queue:

| Outcome | Queue behaviour |
|---|---|
| Linode unreachable, 5xx, rate limit (429) | queued for automatic retry (`RATE_LIMIT` honours `Retry-After`) |
| Bad image / region / type / label / password (`INVALID_IMAGE`, …) | **fails once** with a staff alert — retrying cannot fix a wrong id |

Every API action is written to **Setup → Logs → Module** (request payloads
have the generated password and SSH keys removed).

## Transfer overage and usage

Each Linode plan includes a monthly transfer allowance. The module reports the
instance's transfer usage and allowance on every hourly poll (the
`bw_usage`/`bw_limit` columns, in MB) and can charge the customer for what
goes over it:

- The Linode card on the product page has a **Transfer overage** control:
  enable it, enter Linode's egress cost per GB for the region(s) you sell (see
  Linode's pricing page - the API does not expose the regional rates) and your
  own markup. The customer is charged the sum per GB.
- PNLCS's own overage column holds a per-MB rate in `decimal(10,4)`, so it
  cannot express rates like $0.005/GB (the minimum is $0.1024/GB). The module
  therefore raises ordinary PNLCS billable charges (`BillableItem`) from the
  poll: once the unbilled overage reaches $5, and the remainder when the
  monthly allowance resets. PNLCS invoices them like any one-off charge.
- If you also enable PNLCS's built-in overage, the customer is billed twice -
  the product card warns when it is on and has a **Turn off PNLCS's built-in
  overage** checkbox, the only place to switch it off (PNLCS has no screen
  for it).
- Disk overage does not apply: Linode reports the disk allocation, not the
  disk actually in use.

The customer's card shows transfer used against the allowance, the GB over it,
a usage bar and the plan's allowances (vCPU, RAM, disk, transfer); CPU is live
in the resource strip. Linode's API does not report memory or disk in use, so
those are shown as the plan's allowance.

## Billing caveat

Linode bills an instance while it exists, even when it is powered off.
**Suspend** stops the server but does not stop Linode's charge; **terminate**
is what frees the resources. If you suspend for non-payment, terminate after
your retention period.

## Service pages

- **Staff** page: a Linode instance card (status, region, plan, image, IPs,
  created, Cloud Manager link) plus boot/shutdown/reboot/snapshot and
  status-refresh buttons in Module Actions.
- **Client** page: PNLCS's own panel design (`sv-*` classes, like the Panelica hosting page). The main view shows the **Server** panel full height beside **Usage & billing** (transfer used/left, allowance bar with an 80/90/100% warning, the plan's allowances) and a **Manage** panel whose buttons open each section as its own page (`?vps_section=...` on the same service page, with a back link): **Access & DNS** (IPv4/IPv6, copyable SSH command, per-IP reverse DNS), **Controls** (power, hostname, root password), **Snapshots** (latest snapshot, take/restore), **Reinstall** and **Recent activity**. CPU, network in/out, disk and transfer are live tiles; a new server has no CPU/network readings for about 15 minutes and the tiles wait until then; RAM/disk in use are not reported by the API. The page renders without an API call, then the tiles load live through PNLCS's usage endpoint; the hourly poll fills the transfer and billing columns.
- The customer's page does **not** show the server record's hostname or
  address (that is the Linode API endpoint, `api.linode.com`, not the
  customer's machine): the module hides PNLCS's Server Information panel
  (`servicePageHides()`) and shows the instance's own details instead. There is
  also no "Open in Linode" link for customers - Cloud Manager belongs to the
  operator's Linode account, not theirs.
- A stale recorded status (for example "provisioning" long after the instance
  is up) hides status-dependent buttons; **Refresh status** re-reads the
  instance and stores what Linode reports.
- Both cards are returned as rendered HTML rather than as views: PNLCS passes
  a panel to its page as view data and prints it with `{{ }}`, and a view
  handed over that way is rendered to a string and escaped — the customer
  would read the markup.
- On activation the customer receives a **"Your Linode VPS is ready"** email
  with the IP addresses, plan, region, image, root password and a link to the
  service page — PNLCS's own welcome mail cannot carry these (it prints the API
  host as the panel URL). A reinstall mails the new root password the same way.

## Tests

The suite fakes every HTTP call and needs no token:

```bash
cd modules/Servers/Linode
../../../vendor/bin/phpunit -c phpunit.xml
```

It uses an in-memory SQLite database. If your PNLCS migrations are not SQLite
compatible, run it against a disposable test database instead and pass
`APP_ENV=testing` (the suite refuses to refresh a non-testing database).

Platform conformance: `php artisan module:check --type=server --name=linode`
should report no issues (manifest, contracts, schemas, credentials).
