# Checkout Credit 1.0.0

Standalone PNLCS addon for the early `InvoicePaid` event on new orders paid with
account credit. Tested against PNLCS 1.38.0 with MariaDB. No theme dependency,
schema changes, cron task, or edits to PNLCS are required.

Extract the archive into `modules/Addons` so `CheckoutCredit/CheckoutCreditModule.php`
exists. Activate **Checkout Credit** under Extensions. Restart long-running
workers and check the addon's status page. To revert, deactivate and restart workers.

The addon uses the PNLCS service provider convention. Only `OrderService` gets
a specialized invoice service. The deferred amount is scoped to one checkout:
`processOrder` clones the invoice service, so a reused order service or a
nested checkout cannot settle another order's request. For a pending order
whose unpaid invoice belongs to the client, the addon hands the recorded
amount to PNLCS's locked `applyCredit` implementation. PNLCS caps the debit at
the invoice balance and the client's available credit, and dispatches
`InvoicePaid` once the invoice is covered. The addon does not log settlement
decisions or retry them. If settlement or an `InvoicePaid` listener throws, the
exception reaches the checkout caller and the invoice may already be paid, so
review the order before retrying. PNLCS handles payment, manual approval rules,
provisioning and retries as usual. Core may provision products configured for
setup on order before payment. The addon does not reconcile old orders or start
queue workers.

Keep this directory when updating PNLCS. Check the status page and test a
credit checkout in staging after upgrades. Other providers replacing either
service can conflict; this addon skips registration if either is already bound.
If upstream fixes checkout, test without this addon before retiring it.

## Regression checks

`tests/checkout.php` is a CLI integration test for an isolated disposable
MariaDB copy of the PNLCS schema with client 1, Panelica product 1, currencies,
pricing and product groups. Use a database named `checkout_` followed by ten
lowercase hex characters, with a dedicated database user of the same name.
Enable only this addon and leave servers, jobs and orders empty. Run from the
PNLCS root with the scratch database credentials in the environment and
`php modules/Addons/CheckoutCredit/tests/checkout.php`. The test changes fixture
data. Discard the database afterwards. No browser or Panelica connection is needed.
The harness covers full, partial and ordinary payments, manual approval,
provisioning failure and a fraud hold. It does not exercise skipped invoice
statuses, repeated settlement or a listener failure.
