# Linode (Akamai) server module for PNLCS

Sell and provision Linode compute instances from PNLCS: create, suspend,
unsuspend, terminate, resize, reset the root password and keep usage data in
sync.

Requires **PNLCS >= 1.36** and PHP 8.4 (the versions PNLCS itself runs on).

## Install

1. Copy this folder to `modules/Servers/Linode` in your PNLCS install.
2. Open **Setup → Modules**: *Linode (Akamai)* appears under Servers, marked
   **Third-party**. Switch it on.
3. Open **Setup → Servers → New server**:
   - **Type**: Linode
   - **Hostname / IP**: `api.linode.com` (or any value; the module always talks
     to the Linode API)
   - **Access Hash**: your Linode **Personal Access Token**
   - Save, then use the module's test action to confirm the token works.
4. Create a product under **Products → New product**:
   - **Server type**: Linode (choose the server or server group)
   - In the **Linode** card pick the region, instance type and image. The
     drop-downs come live from your Linode account once a server is saved.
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
| Linodes | Read/Write | Create, boot, shut down, delete, resize, reset password |
| Account | Read only | Connection test |
| Images | Read only | Image list in the product form (only if you use it) |

## Product settings

Stored in the product's `config_options` by the Linode card (or set by hand):

| Key | Meaning |
|---|---|
| `linode_region` | Region id, e.g. `us-east` |
| `linode_type` | Instance type id, e.g. `g6-standard-2` |
| `linode_image` | Image id, e.g. `linode/ubuntu24-04` |
| `linode_backups` | `1` to enable Linode backups |
| `linode_private_ip` | `1` to assign a private IPv4 |
| `linode_ssh_keys` | SSH public keys, one per line |
| `linode_authorized_users` | Linode account users allowed to log in by SSH |
| `linode_user_data` | Cloud-init user data |
| `linode_firewall_id` | Linode Cloud Firewall id |
| `linode_swap_size` | Swap size in MB |

Defaults for region, type and image can also be set per server; a product
value wins over a server default.

### Letting the customer choose

Create ordinary configurable options on the product with these option keys
(the part before `|` in the option name):

- `linode_region` (choices like `us-east|Newark, NJ`)
- `linode_type` (choices like `g6-standard-2|Linode 4 GB`)
- `linode_image` (choices like `linode/ubuntu24-04|Ubuntu 24.04`)

The customer's choice wins over the product setting. Quantity-style options
are ignored for these keys.

## What the module does

| PNLCS action | Linode API |
|---|---|
| Create | `POST /v4/linode/instances` (root password generated and stored encrypted on the service; SSH keys installed when configured) |
| Suspend | `POST /v4/linode/instances/{id}/shutdown` |
| Unsuspend | `POST /v4/linode/instances/{id}/boot` |
| Terminate | `DELETE /v4/linode/instances/{id}` |
| Change password | `POST /v4/linode/instances/{id}/password` |
| Change package | `POST /v4/linode/instances/{id}/resize` |
| Usage update | `GET /v4/linode/instances` (paginated; disk limit, specs, IP, status) |
| Connection test | `GET /v4/account` |

Create is idempotent: a service that already has a Linode id is never
provisioned twice, so PNLCS's retry queue is safe. A failed create returns the
API's own validation message and leaves the service pending.

## Billing caveat

Linode bills an instance while it exists, even when it is powered off.
**Suspend** stops the server but does not stop Linode's charge; **terminate**
is what frees the resources. If you suspend for non-payment, terminate after
your retention period.

## Client area

The service page shows a Linode card with the instance label, status, region,
plan, image, IPv4/IPv6 and recorded specs, plus a link to Linode Cloud Manager.
Data is refreshed by PNLCS's usage task; the page itself makes no API calls.

## Tests

The suite fakes every HTTP call and needs no token:

```bash
cd modules/Servers/Linode
../../../../vendor/bin/phpunit -c phpunit.xml
```

It uses an in-memory SQLite database. If your PNLCS migrations are not SQLite
compatible, run it against a disposable test database instead and pass
`APP_ENV=testing` (the suite refuses to refresh a non-testing database).
