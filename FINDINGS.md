# PNLCS Themes & Plugins — Security / API-Abuse Review Findings

**Date:** 2026-12-20 (report generated from local static review; no product code modified)
**Revision reviewed:** `HEAD` = `3fe73f4` (worktree clean), local PNLCS runtime `1.38.0`
**Scope (all five packages):**
`themes/cloudzy`, `modules/Addons/CloudzyStudio`, `modules/Servers/Linode`, `modules/Addons/SslNavVisibility`, `modules/Addons/CheckoutCredit`, plus release/packaging artifacts in `dist/` and `tools/`.

**Status legend:** `[x]` completed · `[~]` in progress · `[*]` todo (remediation not yet applied)
**Review status:** code review and finding verification are complete; remediation items below are `[*]` todo because no product code was edited.

---

## 1. Confirmed findings (verified in code / repository history)

### 1.1 Linode — plan/option change can silently cancel/delete backups (data loss)

- [*] ISSUE High: Backup cancellation on plan/option change is silent and can destroy existing backups - compute the target backup choice before core mutates option rows, require explicit confirmation whenever backups go from enabled to disabled, and block the change unless the client acknowledges the loss.

  - **Where:** `modules/Servers/Linode/LinodeModule.php:746-753, 768-783`; core ordering: `app/Services/UpgradeService.php:528-531`; hidden warning: `app/Http/Controllers/Client/ServiceController.php:428`, `resources/views/client/services/upgrade.blade.php:63-70`.
  - **Trigger:** A client changes the plan or an option group on a Linode service. Core replaces the stored option selection rows before `changePackage` runs, so the module sees the already-mutated selection (for example, the backups option is absent). For target plans with no option group, the upgrade view hides the warnings block entirely, and there is no `packageChangeProblems` guard or confirmation checkbox.
  - **Impact:** Existing Linode backups are cancelled/deleted by the provider without the client being warned or asked to confirm. Data loss is permanent and contradicts the README/comments that describe a confirmation flow.
  - **Fix:**
    1. Capture the effective backup setting from the service's pre-change option selection before core mutates it (or pass the intended target selection through the change context).
    2. When backups transition `enabled → disabled`, always surface an explicit warning/checkbox even if the target plan has no option groups.
    3. Reject/abort the package change via the core `packageChangeProblems` mechanism if the confirmation is missing.
    4. Add regression coverage for plan change, option-only change, and option-less target plan.

### 1.2 Linode — password reset timeout/retry path can reset password without reboot and leave status stuck

- [*] ISSUE High: Password reset retry/timeout handling can skip the required reboot and leave the service permanently `shutting_down` - make the reset state machine idempotent, only return the new password after a confirmed boot, and reconcile/re-poll or roll back cleanly on timeout.

  - **Where:** `modules/Servers/Linode/LinodeModule.php:120, 122, 1598-1713` (key lines `1639-1640`, `1652-1675`, `1684-1700`); UI form: `resources/views/client-panel.blade.php:831`.
  - **Trigger:** A client resets the root password with `reboot_after=1`. The provider shutdown/boot takes longer than `PASSWORD_SHUTDOWN_TIMEOUT = 45` seconds with `PASSWORD_POLL_SECONDS = 2`. The timeout return path short-circuits; retry while the instance is offline can call password reset again without performing the reboot, and the retry path does not transition the recorded service status out of `shutting_down`.
  - **Impact:** Root credential can be changed while the server is still running/offline, the client receives a password that may not match the next boot, the instance can require manual recovery, and the service row remains stuck in `shutting_down` so later management actions are blocked or misleading. In addition, the shutdown wait loop (`:1652-1675`) sleeps 2 s and re-reads the instance synchronously inside the web request, counting only 2 s per iteration regardless of actual API latency (client timeout is 60 s, plus 429 retry sleeps in `LinodeClient.php:56-62`): up to ~22 blocking API GETs can hold a PHP worker for many minutes, and if the poll gives up at `:1673-1675` the instance is left powered off.
  - **Fix:**
    1. Track password-reset operations as explicit states (requested → reset → reboot submitted → boot confirmed) and make retries resume/idempotently observe the same operation instead of re-issuing reset.
    2. Only return/display the password after confirming the reboot succeeded (or provide a clearly labeled pending state with a safe recovery path).
    3. On timeout, re-queue reconciliation or restore the prior status and tell the user what happened; never leave `shutting_down` without an ownership/recovery path.
    4. Add tests for timeout, offline retry, and reboot-required enforcement.

### 1.3 Linode — rescue state tracking records failed attempts and can corrupt the "last state action"

- [*] ISSUE Medium: Failed rescue attempts corrupt rescue state tracking and can mislead later boot/shutdown decisions - only record rescue state after a successful provider response and reconcile `linode_rescue_mode` consistently on both success and failure.

  - **Where:** `modules/Servers/Linode/LinodeModule.php:1457-1461, 2722-2725, 2834-2859, 2884-2886`.
  - **Trigger:** A rescue-mode start/stop request fails at the provider. The failed attempt is still logged, and `rescueIsLastStateAction()` does not inspect the response `ok`/status, so it treats the failed rescue call as the latest state action. On the failure path, `linode_rescue_mode` is not written, leaving stored state out of sync with the last logged action.
  - **Impact:** The module can believe rescue mode is active/inactive incorrectly; subsequent customer actions (boot, shutdown, rescue toggle, UI hints) can target the wrong state or leave the server stranded in rescue mode.
  - **Fix:**
    1. Gate logging and `linode_rescue_mode` updates on `$result['ok']`;
    2. Make `rescueIsLastStateAction()` verify success/status rather than only action type;
    3. On failure, clear or preserve the previous rescue flag explicitly and surface the provider error;
    4. Cover failed-start and failed-stop sequences in tests.

### 1.4 Linode — browser SSH console does not verify the SSH host key (MITM exposure; worker-exhaustion via blocking poll)

- [*] ISSUE High: The browser SSH console opens `phpseclib\Net\SSH2` without host-key verification, exposing the root password and command output to a network MITM - pin/verify the server host key before sending credentials and bound synchronous request resource use.

  - **Where:** `modules/Servers/Linode/LinodeShell.php:87-101, 136-139`; route/middleware: `modules/Servers/Linode/routes.php:11-16`; `Http/Controllers/ShellController.php:16-38`.
  - **Trigger:** A client uses the web console to execute a command. `openSsh()` constructs `new SSH2($host, 22, $timeout)` and immediately calls `login($user, $password)`; there is no host-key fingerprint check, known_hosts comparison, or pinned key. phpseclib 2 accepts the presented server key by default. Also, the route is synchronous with a 10s connect timeout and 20s exec timeout under `throttle:60,1`, so slow/hostile hosts can pin PHP workers.
  - **Impact:** An attacker on the network path can present a fake SSH server, capture the root password (`$service->password`), and read/inject executed root commands. Separately, repeated slow connections can exhaust web workers (application-level DoS) within the allowed throttle.
  - **Fix:**
    1. After obtaining the server host key (or by capturing it during provisioning), verify its fingerprint against a stored/pinned value before `login()` sends credentials and abort on mismatch.
    2. Consider disabling password auth in favor of short-lived keys where possible.
    3. Move long-running SSH execution to a queued job or enforce shorter timeouts/concurrency limits.
    4. Add a test double asserting mismatch rejection before login.

### 1.5 Release integrity — existing `dist/` archives were overwritten and version numbers were reset

- [*] ISSUE Medium: Already-released `dist/` archives were overwritten in place and package versions were rolled back, breaking immutable-release/version-monotonicity guarantees - restore monotonically increasing versions, publish new archive filenames, and add a no-overwrite/checksum guard.

  - **Where:** `dist/` history, commits `77ccf1d` and `c81409c`; source versions: `modules/Addons/CloudzyStudio/CloudzyStudioModule.php:26` (`VERSION = '1.0.1'`), `themes/cloudzy/theme.json` (`1.0.1`), `modules/Servers/Linode/pnlcs.json` (`1.0.1`).
  - **Trigger:** Commit `c81409c` replaced existing archives in place (`dist/cloudzy-studio-v1.0.1.zip` 206852→201164 bytes, `dist/cloudzy-theme-v1.0.1.zip` 112799→110533 bytes, `dist/linode-server-module-v1.0.1.zip` 170080→168907 bytes). The same change reset versions from Studio `1.4.5→1.0.1`, Linode `1.1.12→1.0.1`, Cloudzy `1.2.2→1.0.1`; an earlier commit also reduced `dist/` from 38 files to 5 and renamed archives to `-v1.0.1`.
  - **Impact:**
    - Users/operators who downloaded a `v1.0.1` ZIP earlier get different bytes under the same version, so integrity/audit expectations and cache assumptions fail.
    - `AddonManager.php:163-172` only schedules an addon upgrade when the installed version is greater than the recorded version. Re-activation records the lower `1.0.1`, suppressing future upgrade detection until a version exceeds the previously recorded high-water mark (current `upgrade()` being a no-op limits immediate code impact, but the upgrade gate is silently broken).
    - Asset cache busting resets to a previously used `?v=1.0.1`; `AssetController.php:49-53` serves assets with `Cache-Control: public, max-age=3600`, so clients may keep stale assets for up to an hour after deployment.
  - **Fix:**
    1. Restore/bump versions above the highest previously shipped values (or introduce a monotonically increasing build/version scheme) in `theme.json`, `pnlcs.json`, and `CloudzyStudioModule::getVersion()`.
    2. Never overwrite an archive; create a new versioned filename even for rebuilds.
    3. Add packaging-script refusal to overwrite existing files (verify current scripts already check; keep sealed) and record SHA-256 checksums in release notes/README.
    4. Avoid resetting version high-water marks in future commits; enforce via CI check against `dist/`.

### 1.6 Linode — module migration is registered but not applied by documented install flow

- [*] ISSUE Medium: Linode's upgrade-table migration is not run by the documented install steps, leaving fresh installs without the new schema - document/run `php artisan migrate --force` as part of enable/install, or have the module apply its own migration idempotently.

  - **Where:** `modules/Servers/Linode/LinodeServiceProvider.php:11` registers `database/migrations/2026_12_19_000000_expand_upgrade_values_on_upgrades_table.php`; `modules/Servers/Linode/README.md` install section omits `php artisan migrate --force`. Core runs new migrations during core updates, not necessarily when enabling a server module on an existing install.
  - **Trigger:** Operator installs/enables the Linode module on an already-installed PNLCS 1.38.0 instance by following `README.md`; the new migration never runs.
  - **Impact:** Missing/changed upgrade-table columns lead to SQL errors during upgrade/order flows or data that cannot be saved. This is a correctness/availability defect with security relevance if provisioning/upgrade flows fail mid-transaction.
  - **Fix:** Add explicit migration step to `README.md`/install docs and/or run the module migration from the module activation hook in a safe, idempotent way. Add an install smoke test.

### 1.7 Cloudzy Studio / theme — hardcoded asset-cache version out of sync with theme

- [*] ISSUE Low: Asset cache-busting version is hardcoded inconsistently (`1.2.9` vs `1.3.3`), leaving stale-asset windows and a failing test - source the version from one authoritative place and update the stale test expectation.

  - **Where:** `modules/Addons/CloudzyStudio/Support/Head.php:50` hardcodes `?v=1.2.9`; theme views use `?v=1.3.3` (`themes/cloudzy/views/welcome.blade.php:44, 81`, `sections/styles.blade.php:6-7`, `client/layouts/app.blade.php:80-82`, `client/auth/split.blade.php:17`); `themes/cloudzy/tests/theme-homepage.test.cjs:18` still expects `hero-globe.js?v=1.2.9`, causing the Node baseline to report 41/42 passing.
  - **Trigger:** Browser loads admin/client pages after a Cloudzy Studio/theme asset change. Different pages/controllers emit different `?v=` values, and the stale test hides the drift.
  - **Impact:** Clients can mix cached and current CSS/JS (UI breakage, stale behavior); the test suite has a standing false-failure baseline that masks regressions; if values ever roll backward, the existing `max-age=3600` cache can serve stale assets.
  - **Fix:** Centralize version resolution (e.g. from `CloudzyStudioModule::getVersion()`/one theme manifest) and use it in `Head.php`, all theme views, and the test. Remove the hardcoded duplicate strings.

### 1.8 Linode — plaintext root password is included in "server is ready" and rebuild emails

- [*] ISSUE Low: Plaintext root credentials are sent by email on provisioning and reinstall - deliver a one-time in-panel/secret link or require the client to set the password on the service page instead of mailing it.

  - **Where:** `modules/Servers/Linode/LinodeModule.php:3847` (`'The root password is: '.$data['root_credential']`) and `:3883` (`'The new root password is: '.$password`), sent with `Mail::raw` at `:3854-3856` and `:3893+`. The comment at `:3862-3865` notes the password is intentionally not flashed because flash messages are logged to the module log.
  - **Trigger:** A new Linode VPS becomes ready or a client reinstalls it; the customer's email address receives the root password in cleartext.
  - **Impact:** Root credential persists indefinitely in mailbox providers, backups, mail logs, and forwarded threads; compromise of the email inbox directly yields root access. Plain SMTP transport without end-to-end protection could expose it in transit.
  - **Fix:** Do not include passwords in email. Send a link to the authenticated client panel instead, force a password reset on first panel visit, or show the password once in the session; if email must be used, use a short-TTL one-time secret and avoid storing it.

### 1.9 Cloudzy Studio — admin-supplied promo/footer URLs allow protocol-relative `//host` values

- [*] ISSUE Low: Navigation promo and footer URL validation accepts `//attacker.tld` while widget URL validation explicitly rejects it - align all URL validators to reject protocol-relative forms and non-http(s) schemes.

  - **Where:** `modules/Addons/CloudzyStudio/Support/Settings.php:431-435` (`sanitizeNavPromo`: only checks starts with `/` or `#` or `^https?://`) and `:494-498` (`sanitizeFooter`); inconsistent with `modules/Addons/CloudzyStudio/Support/Page.php:514-528` (`Page::url()` explicitly rejects `str_starts_with($url, '//')`). Rendered escaped at `themes/cloudzy/views/sections/navigation.blade.php:117` and `sections/footer.blade.php:163`.
  - **Trigger:** An admin (or a compromised/low-privilege admin session with settings permission) saves `//example.com/path` as the promo/footer URL. It passes validation because it starts with `/`.
  - **Impact:** Low (requires admin action, output is HTML-escaped so no XSS) — creates an off-site/protocol-relative link that can be used for phishing or open-redirect-style navigation under a trusted host.
  - **Fix:** Reject `str_starts_with($url, '//')` (and optionally backslashes/control chars) in both sanitizers, matching `Page::url()`. Add unit tests for `/path`, `//host`, `javascript:`, `https://`, `#anchor`.

### 1.10 Repository hygiene — trailing blank line at EOF fails `git diff --check`

- [*] ISSUE Low: `git diff --check 6eb1d59~1 HEAD` exits 2 because `modules/Servers/Linode/resources/views/checkout-region-map.blade.php:1191` has a new blank line at EOF - remove the trailing blank line and add whitespace check to CI.

  - **Where:** `modules/Servers/Linode/resources/views/checkout-region-map.blade.php:1191`.
  - **Trigger:** Run `git diff --check 6eb1d59~1 HEAD` (or apply a patch containing this commit range).
  - **Impact:** Review/CI whitespace gate fails (exit code 2); patch tooling/checks may reject or churn.
  - **Fix:** Delete the extra trailing newline, verify `git diff --check` exits 0 for the range, and run it in CI.

### 1.11 Packaging scripts and release docs use archive names without the checked-in `-v` prefix

- [*] ISSUE Low: Packaging script output names (`cloudzy-theme-<version>.zip`, `cloudzy-studio-<version>.zip`) do not match the checked-in `-v1.0.1` archive names - standardize on one naming scheme (including the `v` or renaming the next release) and update script and docs together.

  - **Where:** `tools/package-cloudzy.ps1:63-64`, `tools/package-cloudzy.sh:64, 69`; `modules/Servers/Linode/test-suite.md:169-171, 177`; checked-in archives `dist/cloudzy-theme-v1.0.1.zip`, `dist/cloudzy-studio-v1.0.1.zip`, `dist/linode-server-module-v1.0.1.zip`.
  - **Trigger:** Maintainer runs the packaging script for a release and compares the produced filename with existing archives/README upload instructions.
  - **Impact:** Release operator confusion and risk of uploading mismatched artifacts or overwriting the wrong file; automated update/version checks keyed on filenames may miss packages.
  - **Fix:** Pick the canonical scheme (recommend `-v<version>.zip` to match existing archives and README), update both scripts and `test-suite.md`, and add a packaging test that asserts generated filenames.

### 1.12 Linode - client actions amplify requests against the shared operator API token

- [*] ISSUE Medium: Client-triggerable endpoints multiply Linode API calls against one shared operator token, allowing quota starvation and 429-induced worker blocking - add caching/coalescing, stricter per-client throttles, and async/queued refreshes.

  - **Where:** shared token per server/account `LinodeModule.php:2681-2684`; live usage `snapshot()` issues 3 GETs per call (`:1026-1028`) on every service view (throttle `routes.php:12` 60/min), plus hourly bookkeeping (`:1039`, `refreshHourlyState()` `:1122-1192`); `serverRefresh` performs ~10 calls per click (`:1521`, `:1531`, `:1537-1540`, `:1546`); hourly `usageUpdate()` ~4 calls per service (`:854`, `:900-902`, `:906`); catalogue paging can fetch up to 25×500 items (`LinodeCatalog.php:195-199`, `LinodeClient.php:125-147`).
  - **Trigger:** An authenticated client repeatedly views the service page / clicks "Refresh" / triggers usage endpoints within allowed throttles. Caches exist (catalog 5 min, card data 2 h, hourly guard 55 min) but do not prevent repeated live calls; on 429 `LinodeClient.php:56-62` sleeps up to 5 s and retries once, holding the request longer.
  - **Impact:** One client can exhaust the shared Linode API rate limit, breaking provisioning/management for all tenants, and tie up PHP workers through synchronous retries/sleeps.
  - **Fix:** Cache/coalesce usage snapshots with short TTLs and locks, reduce per-click calls, enforce stricter per-client throttles/backoff, fail fast on 429 instead of sleeping in-request, and move polling/refresh work to queued jobs.

### 1.13 Linode - raw exception message returned to customers/staff

- [*] ISSUE Low: `LinodeClient` returns raw exception text in user-visible errors, bypassing provider-name neutralization and potentially leaking internal paths/URLs - return a generic message and log the exception internally with sanitized context.

  - **Where:** `modules/Servers/Linode/LinodeClient.php:86-89` (`return $this->failure(0, $e->getMessage())`), rendered into messages such as `LinodeModule.php:469`; provider-name neutralization only applies in `messageFor()` at `LinodeClient.php:180`. No token leakage found (token is only in the `Authorization` header; logs record `path`/`reason` at `:83`, `:87`).
  - **Trigger:** Any non-connection `\Throwable` during a Linode API call (e.g., malformed response/type error).
  - **Impact:** Internal implementation details (class/file paths, internal endpoints) exposed in client-facing responses; inconsistent white-label handling.
  - **Fix:** Log full exception server-side with request context, return a stable generic error string from the client.

### 1.14 Linode - unauthenticated outbound API call during public storefront rendering

- [*] ISSUE Low: Public store plan rendering makes an unauthenticated outbound HTTPS call to `api.linode.com` on cache misses without a stampede lock - pre-warm/queue the catalogue refresh and serve cached/default data without blocking public requests.

  - **Where:** `modules/Servers/Linode/StorePlans.php:84-107` (`Cache::remember('linode_store_specs_v1', 10 minutes, ...)` calls `Http::...->timeout(3)->get(LinodeClient::BASE_URL.'/linode/types', ...)`); returns last cached specs or `[]` on connection failure. The request carries no token (verified by existing test `tests/LinodeModuleTest.php:1802-1841`).
  - **Trigger:** Any unauthenticated visitor loads `client/store` after the 10-minute cache expires; concurrent visitors miss simultaneously (no lock).
  - **Impact:** Up to 3 s added latency for storefront visitors per miss and concurrent request fan-out to the provider API; minor availability/latency concern, no credential exposure.
  - **Fix:** Refresh asynchronously or via a scheduled job with a lock, keep long-lived last-good specs, and make public rendering non-blocking on failures.

### 1.15 Linode - non-atomic hourly state guard can duplicate API/database work

- [*] ISSUE Low: `refreshHourlyState()` uses check-then-act caching, allowing concurrent requests to duplicate sync/API/database work - use `Cache::lock`/atomic add so only one worker performs each hourly refresh.

  - **Where:** `modules/Servers/Linode/LinodeModule.php:1122-1192` (`Cache::has($key)` at `:1125`, work through `:1189`, `Cache::put` at `:1191`). Billing itself is serialized by a DB lock and counters (`:3299-3342`), so no double-charge defect was found.
  - **Trigger:** Two requests for the same service pass the cache check before the first writes the cache key.
  - **Impact:** Duplicated provider GETs, sync writes and catalog warming; no confirmed billing duplication.
  - **Fix:** Acquire a per-service cache lock (or atomic `add`) around hourly work and release/put at completion.

### 1.16 Stale comments/docs, dead constant, and test documentation errors

- [*] ISSUE Low: Several code comments/docs are stale or factually wrong (route claims, dead constant, test counts), misleading future security/maintenance review - correct or remove the stale statements and dead constant in the same remediation pass.

  - **Where / details:**
    - `modules/Servers/Linode/resources/views/client-panel.blade.php:41-42`: says "Modules cannot add client routes", but `modules/Servers/Linode/routes.php:11-16` registers the module's own `client.services.vps.shell` route. Misleads reviewers about the attack surface.
    - `modules/Servers/Linode/LinodeModule.php:125`: `PRIVATE_IPV4_LIMIT` is defined but unused (dead constant); adjacent comments at `:127-133, 740-745, 2824-2831` are stale (plan-change options come from the already-replaced service selection; dropping backups deletes all backups).
    - `modules/Servers/Linode/README.md:214, 238`: stale descriptions of option/backup behavior; install flow omits migration (see 1.6).
    - `modules/Servers/Linode/test-suite.md:123`: attributes 157 tests to `LinodeModuleTest.php`; actual split is 141 in `LinodeModuleTest.php` plus 16 in `LinodeShellTest.php`, and several test files are omitted from the doc.
    - `modules/Addons/CloudzyStudio/README.md` states "No database tables" (currently true for owned tables, but a legacy migration path drops `cloudzy_*` tables — document that behavior to avoid operator surprise).
  - **Impact:** No direct runtime exploit, but stale security-relevant comments (especially "modules cannot add client routes") hinder review and can cause regressions in tests/docs.
  - **Fix:** Update comments/docs to match actual behavior, remove `PRIVATE_IPV4_LIMIT` or use it, and fix test-suite counts/coverage list.

### 1.17 CheckoutCredit - deferred settlement runs after parent side effects; minor state-handling gaps

- [*] ISSUE Low: Deferred credit is applied only after core order side effects, so a skipped/capped settlement can leave provisioned/fraud-screened orders with less or no credit spent - settle under the same transaction/locking boundary as order placement or explicitly re-check/handle failed settlement.

  - **Where:** `modules/Addons/CheckoutCredit/CheckoutInvoices.php:13-17, 19-26`; `modules/Addons/CheckoutCredit/CheckoutOrders.php:13-40`; confirmed against runtime `app/Services/OrderService.php:269-317` (parent fires `OrderPlaced`, runs fraud screening, provisions `auto_setup='order'` products, and auto-approves test accounts before `processOrder` returns and `settle()` at `CheckoutOrders.php:35` runs).
  - **Trigger:** Concurrent request spends the credit or changes the invoice status between order creation and deferred settlement; or settlement caps the debit below the deferred amount. Core itself provisions `auto_setup='order'` services before payment, so the addon widens an existing window rather than creating a new class; the fraud-hold path correctly leaves credit untouched (`CheckoutOrders.php:29-31`).
  - **Impact:** Customer can receive provisioned order side effects while the invoice remains partially/unpaid and credit is not consumed as expected; requires a race/edge condition.
  - **Fix:** Settle inside the transaction before side effects (or compensate/roll back if settlement fails), surface settlement shortfalls, and add concurrency tests.
- [*] ISSUE Low: A non-`unpaid` invoice status at settlement silently discards deferred credit; `settle()` is not idempotent - broaden/strictly handle status transitions with logging and clear the deferred entry after settling.
  - **Where:** `CheckoutOrders.php:34` (requires exact `InvoiceStatus::Unpaid`), `CheckoutInvoices.php:19-26` (`$deferred` entry never cleared).
  - **Trigger:** A concurrent gateway payment makes the invoice `partially_paid`/`overdue` before `settle()`; or a future caller invokes `settle()` twice on the same cloned instance.
  - **Impact:** Credit is retained but invoice not settled as intended (no log); a future duplicate `settle()` could attempt a duplicate credit application (core row locks prevent negative balances but not duplicate intent).
  - **Fix:** Log/exit explicitly on unexpected statuses and `unset($this->deferred[$invoice->getKey()])` once settled; add a test for repeated `settle()`.
- [*] ISSUE Low: CheckoutCredit provider ordering/state-mutation hardening - prefer `singleton`/explicit conflict error or documented priority and avoid mutating `$this->invoiceService` on a shared service instance.

  - **Where:** `modules/Addons/CheckoutCredit/CheckoutCreditServiceProvider.php:13-18` (skips silently with warning if another provider already bound either service and uses `bind()`); `CheckoutOrders.php:15-27` (temporarily mutates instance property, restored in `finally`).
  - **Trigger:** Another extension registers `OrderService`/`InvoiceService` earlier (addon silently disabled), or the same service instance is reused concurrently (Octane/fibres/nested listeners not on the same stack).
  - **Impact:** Silent loss of credit behavior or cross-request contamination under shared-instance runtimes; not triggered in standard PHP-FPM requests today.
  - **Fix:** Fail loudly on binding conflicts or declare ordering in docs; pass the scoped invoice service explicitly instead of mutating shared state.

### 1.18 Cloudzy theme — stored XSS on the public homepage via Markdown sections (rich-text / media-text)

- [*] ISSUE High: Stored XSS on the public homepage through `Str::markdown` rendering of admin-saved section bodies - pass safe CommonMark options (`html_input => 'escape'`, `allow_unsafe_links => false`) or run the rendered output through `Page::sanitizeHtml()`.

  - **Where:** `themes/cloudzy/views/sections/rich-text.blade.php:12`; `themes/cloudzy/views/sections/media-text.blade.php:19`; rendered via the legacy homepage loop in `themes/cloudzy/views/welcome.blade.php:57-67` whenever no Cloudzy Studio page document is active.
  - **Trigger:** An admin with `manage_settings` saves a homepage rich-text/media-text section body containing raw HTML (e.g. `<script>...</script>` or `<img src=x onerror=...>`) or an unsafe Markdown link (`[x](javascript:alert(1))`). Core section settings accept arbitrary strings without HTML filtering; `Str::markdown()` uses Laravel/CommonMark defaults, verified in the runtime vendor (`vendor/league/commonmark/src/Environment/Environment.php`: `html_input` default `ALLOW`, `allow_unsafe_links` default `true`). Output is printed unescaped via `{!! ... !!}`.
  - **Impact:** Persistent XSS runs for every visitor of the public homepage, including full administrators browsing the site; a settings-role admin can escalate to full-admin session actions (e.g. theme installation is full-admin only). Also enables defacement/credential phishing on the storefront domain.
  - **Fix:** Call `Str::markdown($body, ['html_input' => 'escape', 'allow_unsafe_links' => false])`, or pipe the Markdown HTML through the existing allow-list `Page::sanitizeHtml()`; add tests with `<script>`, event-handler attributes, and `javascript:` links for both sections.

### 1.19 Cloudzy theme — unvalidated `cta_url` in media-text section allows `javascript:` links

- [*] ISSUE Medium: Media-text section CTA URL is escaped but not scheme-validated, allowing stored `javascript:` execution on click - validate the URL with the same scheme allow-list used by `Page::url()` before rendering (reject `javascript:`, `data:`, protocol-relative, control chars).

  - **Where:** `themes/cloudzy/views/sections/media-text.blade.php:21` (`href="{{ $c->get('cta_url')->content_value ?? '#' }}"`); contrast `modules/Addons/CloudzyStudio/Support/Page.php:514-528` which rejects unsafe schemes and `//`.
  - **Trigger:** A `manage_settings` admin saves `cta_url = javascript:alert(document.cookie)` on a media-text homepage section (with `cta_text` set so the link renders).
  - **Impact:** Any visitor (or admin) clicking the CTA executes attacker-supplied JS in the site origin; combines with 1.18 as stored XSS attack surface.
  - **Fix:** Validate/sanitize `cta_url` server-side in the theme view (allow only `http(s)://`, root-relative single `/`, or `#` anchor; reject `//`, backslashes, control chars) and add a regression test. Also validate the `image` URL at `:6,14` to http(s)/local paths.

### 1.20 Cloudzy Studio — prototype pollution sink in Website builder inline edit (latent)

- [*] ISSUE Low: `applyInlineEdit()` walks and assigns iframe-supplied `path` segments on widget props without blocking `__proto__`/`constructor`/`prototype` - reject dangerous path segments and use own-property checks.

  - **Where:** `modules/Addons/CloudzyStudio/assets/js/page-builder.js:1288-1304` (path split/assignment at `:1293-1300`); caller validates only widget id and `path.length <= 40` at `:1474-1477` (also origin/source at `:1437-1440`).
  - **Trigger:** A `postMessage` `inline-edit` event with `path = "__proto__.x"` walks to `Object.prototype` and assigns the property. Not currently exploitable because the canvas DOM (`data-cz-edit`) is server-rendered from sanitized documents via same-origin iframe, but any future trusted-source bug in canvas rendering becomes admin-UI code execution.
  - **Impact:** Latent client-side prototype pollution in the admin builder; potential XSS/UI tampering if an injection point into canvas `data-cz-edit` values appears.
  - **Fix:** Reject path segments in `['__proto__', 'constructor', 'prototype']` (and non-identifier segments) before walking; use `Object.prototype.hasOwnProperty.call(target, key)` and safe property assignment.

### 1.21 Cloudzy Studio — Theme delete lacks the full-administrator check used by install

- [*] ISSUE Low: Any `manage_settings` admin can delete installed non-active themes without confirmation, while theme upload requires full administrator - require `is_full_admin` and confirmation for theme deletion (or explicitly document parity with core).

  - **Where:** `modules/Addons/CloudzyStudio/Http/Controllers/ThemeController.php:60-69` vs install check at `:45-49`; mirrors core `Admin/SettingController.php:616-625` (core has the same permission behavior).
  - **Trigger:** A non-full admin with `manage_settings` POSTs the delete route with an installed theme slug.
  - **Impact:** Destructive action (theme files removed) available to a lower-privileged admin; not a privilege-escalation beyond core parity, but inconsistent with the addon's own install rule and could remove restore options.
  - **Fix:** Add `auth('admin')->user()?->role?->is_full_admin` check (abort 403) and confirmation field for delete, and consider whether core should be updated similarly.

### 1.22 Cloudzy Studio — theme download temp-file race

- [*] ISSUE Low: Theme download writes to a fixed `storage/app/tmp/{slug}-v{version}.zip` path with `ZipArchive::OVERWRITE` and deletes after send, so concurrent downloads can corrupt/truncate each other - use a unique temporary file per request and clean it in a `finally`/response callback.

  - **Where:** `modules/Addons/CloudzyStudio/Http/Controllers/ThemeController.php:75-108` (fixed path `:83-84`, `CREATE|OVERWRITE` `:89`, `deleteFileAfterSend(true)` `:108`).
  - **Trigger:** Two admins download the same theme version concurrently (or a slow download overlaps another request).
  - **Impact:** One response can stream a partially written ZIP or fail because another request deleted/overwrote the temp file; low availability/correctness issue (not directly security).
  - **Fix:** Use `tempnam()`/unique random suffix in a private temp dir with `0600` perms and response cleanup after send; optionally stream directly.

### 1.23 Cloudzy Studio — draft preview URL token may leak via Referer to third-party CDN

- [*] ISSUE Low: Preview pages (token in URL) load third-party CDN/font assets without a `Referrer-Policy: no-referrer` header - add `Referrer-Policy: no-referrer` and/or avoid third-party assets in preview pages.

  - **Where:** `themes/cloudzy/views/cloudzy-preview/website.blade.php:37` (`https://cdn.jsdelivr.net/...` stylesheet); `modules/Addons/CloudzyStudio/Http/Controllers/WebsiteController.php:195-202` sets only `Cache-Control: no-store, private`; preview URL contains `{token}` (`preview(Request $request, string $token)` `:152`).
  - **Trigger:** Admin opens a draft preview; browser requests jsDelivr assets with a Referer header. Modern browser defaults (`strict-origin-when-cross-origin`) send only the origin cross-origin, so the token path is normally stripped; older/legacy policies could send the full URL.
  - **Impact:** Potential exposure of the draft preview token to a third-party CDN, though `Draft` tokens are bound to the admin session (`Support/Draft.php:44-86`) and expire after 2 hours, limiting practical value.
  - **Fix:** Add `Referrer-Policy: no-referrer` on preview responses and avoid external CDN loads in builder previews (self-host or omit fonts).

---

## 2. Uncertain / needs verification (not confirmed as exploitable)

- [~] OBSERVATION Linode rescue request sends `volume_id: null` — `modules/Servers/Linode/LinodeModule.php:1450` builds `['disk_id' => $diskId, 'volume_id' => null]`. The official Linode API v4 rescue endpoint schema could not be fetched reliably during this review (network/404), so it is unconfirmed whether the API rejects `null` or treats it as "no volume". **Action:** verify against current Linode API docs/contract and send only fields required by the schema (omit `volume_id` when no volume is selected). Add a request-shape assertion test.

- [~] OBSERVATION Linode image tokens use a static HMAC key — `modules/Servers/Linode/LinodeModule.php:100` (`IMAGE_TOKEN_KEY = 'pnlcs-image-token'`) and `:3612-3631`. Tokens are therefore predictable for any image ID, but `imageFromToken()` at `:1824` is checked against the already-filtered candidate list, so this does **not** allow selecting a disallowed image. **Action (hardening only):** use a per-deployment random key/secret if token opacity is intended. No confirmed vulnerability.

- [~] OBSERVATION `resolveHost()` validates IPv4 format only, not private/reserved/loopback ranges, and the shell route is global/unscoped to Linode products - `modules/Servers/Linode/LinodeShell.php:174-188` accepts any valid IPv4 from `module_data['linode_ipv4']` or the service's `primaryIp()`, including `127.0.0.1`, `169.254.*`, and `10.*`, then connects to port 22 (`:136-138`). The host comes from provider API data stored in module data, not direct customer input, so SSRF is not currently demonstrated; if module data is stale/tampered it could become an internal-network SSH prober. Related: `modules/Servers/Linode/routes.php:11-17` registers the endpoint on every install and `Http/Controllers/ShellController.php:16-36` checks only ownership, active status, and input length - not that the service is actually a Linode product. **Action:** reject loopback/link-local/private/reserved ranges as defense in depth, and verify the service's server/product is Linode before resolving module data.

- [~] OBSERVATION Root-credential exposure surface is broader than the emails in 1.8 - `modules/Servers/Linode/LinodeModule.php:533, 2664` return `root_credential` in result data passed to core hooks (e.g. `AfterModuleCreate`), and the password is stored in `services.password` and rendered by core in a `data-pw` attribute on the VPS panel. This is intended for VPS management, but any hook/listener or DOM-inspecting script on the client page can read the root password. **Action:** confirm whether all hook consumers need the plaintext credential and avoid putting it in DOM attributes (mask/reveal via authenticated request instead).

- [~] OBSERVATION CSRF on state-changing GET - the `/services/{service}/usage` view path can run billing/bookkeeping work (`modules/Servers/Linode/LinodeModule.php:1171`) during a GET. Laravel's default `SameSite=Lax` session cookie prevents session-bearing cross-site subresource GETs, so practical CSRF impact is low. **Action:** keep bookkeeping idempotent and consider moving billing writes to POST/scheduled jobs.

- [~] OBSERVATION SSL Nav Visibility does uncached DB/module work on every client head, including public pages - `modules/Addons/SslNavVisibility/hooks.php:12-16` runs `SslNav::headHtml()` on every `ClientAreaHeadOutput` (public theme views call it too: `themes/cloudzy/views/welcome.blade.php:46`). In auto mode `Support/SslNav.php:255-268` calls `conditions()` (`:59-136`), which performs module-registry lookups, one `SslModuleSettings` query per required field (`:85-93`) and loads all visible SSL products with `pricing`/`terms` (`:112-117`) with no caching. The admin page evaluates this three times via `status()` (`SslNav.php:245-253`). This is a performance/DoS-amplification concern for unauthenticated storefront traffic, not a confirmed vulnerability. **Action:** cache per-request (or short-TTL cache keyed by relevant settings/product changes) and compute `conditions()` once per call.

- [~] OBSERVATION SSL Nav Visibility stylesheet escaping is incomplete but currently latent - `modules/Addons/SslNavVisibility/Support/SslNav.php:207-214` strips `"`, `\`, CR/LF from the route path but not `<`, `>`, `/`, `{`, `}`, `;`, and the hook is echoed raw into `<head>`. The path comes from `route('client.ssl.index')` (`SslNav.php:190-198`), a fixed parameterless `/client/ssl` route, so no attacker-controlled input reaches it today. **Action (hardening):** escape `<`/`>` (e.g. CSS-escape or strip them) and add tests if the route ever gains user/locale-controlled segments. Note: hiding the nav is cosmetic only; `/client/ssl` remains directly reachable by URL by design.

- [~] OBSERVATION Cloudzy Studio upload validation is extension/mime-whitelisted but has no `image` rule or re-encode - `Http/Controllers/WebsiteController.php:208-232` accepts `mimes:png,jpg,jpeg,webp` and moves to `public/branding/cloudzy` with a random name; uploads are served as static files by extension. Related: `Support/Media.php:18` lists `svg`/`gif` even though no upload endpoint creates them; if an SVG ever lands in that folder it could execute script when opened directly on the same origin. **Action:** add `image` validation with dimension limits and optional re-encoding, and either drop `svg` from the allowed media extensions or sanitize/serve with `Content-Disposition: attachment`/`Content-Security-Policy: sandbox`.

- [~] OBSERVATION Theme ZIP extraction inherits core `ThemeManager::install` behavior without archive entry-name validation - `Http/Controllers/ThemeController.php:51-53` calls core `ThemeManager::install` (`app/Services/ThemeManager.php:196-197` uses `ZipArchive::extractTo()`), so a full-admin-uploaded ZIP may extract files outside the theme directory if core does not validate entries. Full-admin-only and the flaw is in PNLCS core (out of scope to patch here); **Action:** report/verify against core and restrict extraction in core to safe relative entry names.

- [~] OBSERVATION Inline JSON in Cloudzy register view lacks HEX flags - `themes/cloudzy/views/client/auth/register.blade.php:122` embeds `json_encode(Countries::PHONE_PREFIXES)` inside `<script>`. The constant currently contains only country codes and `+NNN` strings (verified in `app/Support/Countries.php`), so it is not exploitable; **Action:** add `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT` for defense in depth.

- [~] OBSERVATION Draft preview GET payload parsing is unbounded but sanitized - `Http/Controllers/StyleController.php:155-160` base64-decodes/`json_decode`s a GET parameter with no explicit length cap; output passes `sanitizeDraftSchemes`/`Style::tokenIsValid` afterwards and is practically bounded by web-server header limits. **Action:** add an explicit length cap and reject malformed payloads early.

- [~] OBSERVATION Expensive admin endpoints are not throttled - `WebsiteController::preview` (`:152-203`) queries all visible products with relations plus the Docker/domain catalogs on each draft refresh, and `LibraryController::index` (`:31-42`) serializes the full settings export. Requires an authenticated `manage_settings` admin, so abuse is limited to insider/admin misuse. **Action:** optionally add targeted throttles/caching.

- [~] OBSERVATION Cloudzy Studio preview `postMessage` handlers validate `event.origin` and `event.source`, but token CSS is injected through `style.textContent` built from arbitrary parent-provided token strings (`themes/cloudzy/views/cloudzy-preview/layout.blade.php:98-140`). Only a same-origin parent (the builder itself) can send messages, so this is not cross-origin XSS in current code. **Action:** optionally validate token values client-side with the same rules as `Style::tokenIsValid()` as defense in depth.

---

## 3. Verified areas with no confirmed security defects

- [x] **Cloudzy Studio admin authorization:** `modules/Addons/CloudzyStudio/routes.php:27-98` — all admin routes are behind `web`, `admin.auth`, `admin.2fa`, and `admin.permission:manage_settings`; only the static asset route is public.
- [x] **Cloudzy Studio asset serving:** `Http/Controllers/AssetController.php:22-53` — filename whitelist and fixed directories, no path traversal; `nosniff` and correct content types.
- [x] **Appearance takeover middleware:** `Support/StudioOwnsAppearance.php:31-80` — only intercepts when Cloudzy is active, admin is authenticated, `manage_settings` is present, and route is a listed core Appearance route; redirects only to fixed targets.
- [x] **Media/upload/delete handling:** `Http/Controllers/WebsiteController.php` (upload restricted to png/jpg/jpeg/webp ≤2048 KB with random filenames; delete requires `confirmed`, basename/regex check and realpath prefix check), `Support/Media.php`, `Http/Controllers/BrandingController.php` (mime/image validation, stored-path/realpath checks), `Support/LibraryController.php` staged import tokens use `[a-f0-9]{24}` and TTL/pruning.
- [x] **Freeform page HTML sanitizer:** `Support/Page.php:544-668` — allowlisted tags/attributes, drops script/style/iframe/object/embed/template/noscript content, validates `href` schemes (`http`, `https`, `mailto`, `tel`; rejects control chars/backslashes/protocol-relative `//`), falls back to escaped text without DOM. `themes/cloudzy/views/page/widget.blade.php:658` outputs only the sanitized `html` prop.
- [x] **Draft/session binding and preview routes:** `Support/Draft.php` binds random tokens to the admin session (TTL 7200s, max 8); preview pages are fixed targets and rendered under the admin's session. `WebsiteController` validates draft/preview/revision payloads.
- [x] **Cloudzy Studio newsletter endpoint:** `Support/NewsletterEndpoint.php` rejects query/fragment/user/pass/control chars/backslashes, allows root-relative or validated http(s) URL; same-origin check gates `@csrf` in `themes/cloudzy/views/page/widget.blade.php:631-643`.
- [x] **Cloudzy theme raw-output sinks other than 1.18/1.19 reviewed clean:** `themes/cloudzy/views/welcome.blade.php:40,46,109` (CSS vars generated by validated token/CSS builders; hook output from module-generated HTML), `sections/navigation.blade.php:117` and `sections/footer.blade.php:163` escape URLs via Blade, `cloudzy-preview/layout.blade.php:98-100` and `website.blade.php:99-102` enforce same-origin/source checks; CSS token values block `< > ; { } \`, `url(`, and unbalanced quotes (`Style.php:532-552`). **Exception:** legacy Markdown sections are vulnerable — see 1.18/1.19.
- [x] **Linode authz, XSS, SQLi, secrets:** `Http/Controllers/ShellController.php:18-25` enforces ownership and active-service checks behind `web`, `banned.ip`, `client.permission`, `auth`, `2fa`, `throttle:60,1` (`routes.php:12`); forms use `@csrf`; all Linode views escape dynamic output (`{{ }}`, `@js`, `@json`) with only two audited raw SVG sinks (`client-panel.blade.php:567` numeric/fixed-color SVG, `checkout-region-map.blade.php:365` static SVG), JS uses `textContent`; no raw SQL; API token is encrypted at rest and never sent to storefront (`tests/LinodeModuleTest.php:1802-1841`); `safeRequest()` strips `root_pass`, keys and `user_data` from module logs (`LinodeModule.php:3780-3789`); token only appears in the `Authorization` header.
- [x] **SslNavVisibility:** `Support/SslNav.php:113` uses parameterized `whereRaw`; `stylesheet()` strips quotes/backslashes/newlines and restricts mode to `[a-z_]`; admin `output()` and `hooks.php` escape labels/values/reasons with `e()`; only generated `<style>` is injected into `ClientAreaHeadOutput`. No SQL injection or XSS found.
- [x] **CheckoutCredit deferred settlement (core mechanics):** `modules/Addons/CheckoutCredit/CheckoutOrders.php:13-40` defers credit until core order processing completes and settles only pending orders whose unpaid invoice matches the client (`$invoice->client_id == $client->id`); `CheckoutInvoices.php` `applyCredit()/settle()` only calls core `parent::applyCredit()` when the deferred amount is > 0, and core `InvoiceService::applyCredit()` locks both rows and caps at client balance/available credit. Fraud orders are not settled (`CheckoutOrders.php:29-31`). No SQL injection, XSS, request-input, IDOR, file, route, or secret-exposure defect found; the transaction/state edge cases are listed in 1.17 and remain open for remediation. Test harness `tests/checkout.php` covers full/partial/ordinary/manual/failure/fraud paths and asserts no global `InvoiceService` override.

---

## 4. Verification evidence and test status

- [x] Static review of all five packages, related core hooks/services (`UpgradeService`, `AddonManager`, `ServiceController`, `AssetController`), `dist/` history, and packaging scripts completed.
- [x] Prior mocked test baselines referenced in this review:
  - Cloudzy Studio PHPUnit: `106/106` pass (from runtime copy, isolated environment).
  - SslNavVisibility PHPUnit: `4/4` pass (from runtime copy).
  - Linode PHPUnit: `157/157` pass using process-only test env and isolated disposable MariaDB on `3309` (never `3307`; SQLite not usable due to core MySQL-specific `SHOW INDEX` migrations).
  - Node tests: `41/42` pass; the single failure is the known stale expectation in `themes/cloudzy/tests/theme-homepage.test.cjs:18` (`hero-globe.js?v=1.2.9` vs theme `1.3.3`), documented as finding 1.7.
- [~] CheckoutCredit `modules/Addons/CheckoutCredit/tests/checkout.php` requires a fresh disposable `checkout_<10 lowercase hex>` database and matching dedicated user on an isolated test MariaDB instance; no test DB was left running. Re-run it on a disposable instance per package test instructions before release, then drop the scratch database/user.
- **Safety:** No real Linode API calls or resources were used; all HTTP/SSH behavior was reviewed statically/mocked. No product code, commits, pushes, uploads, or deletions were performed. Only this report was added. Paid Composio/web lookup cost incurred during the overall review was ~$0.008 (two basic searches); no additional paid calls were made for this report.

---

## 5. Recommended remediation order

1. **1.18** (public homepage stored XSS via Markdown sections) and **1.19** (`javascript:` CTA URL) — immediate patch priority alongside **1.1** (Linode backup data loss) and **1.2** (password reset/reboot state bug).
2. **1.4** (SSH host-key verification) and **1.3** (rescue state tracking).
3. **1.5** (release archive/version integrity) and **1.6** (migration/install completeness).
4. **1.12** (shared-token API amplification/worker exhaustion), **1.8** (plaintext password email), **1.7** (asset version drift), **1.9** (URL protocol-relative validation), **1.13–1.16** (error disclosure, public storefront outbound call, hourly guard race, packaging/hygiene/docs), **1.17** (CheckoutCredit transaction edge cases), and **1.20–1.23** (builder prototype pollution, theme delete permission, download temp-file race, preview Referer).
5. Resolve observations in section 2 (especially Linode rescue payload schema) before publishing the next Linode release, and re-run the package test suites (including CheckoutCredit disposable-DB test) after fixes.
