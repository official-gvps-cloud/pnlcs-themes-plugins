# CloudzyStudio hardening checklist

## Current handoff

- Repository: `official-gvps-cloud/pnlcs-themes-plugins`; working tree was clean at `33500223d060ad8654bf2e1aa25284867d1266d0` before this handoff update. The prior claim that implementation changes are uncommitted is stale.
- Local PNLCS install: `C:\Users\moran\AppData\Local\Temp\pnlcs-upstream-1370\repo`.
- Local server: `http://127.0.0.1:8098` (started and verified HTTP 200 on 2026-12-16).
- PHP 8.4: `C:\Users\moran\AppData\Local\Temp\pnlcs-audit-1370\php84\php.exe`.
- Credential source path only: `C:\Users\moran\AppData\Local\Temp\pnlcs-audit-1370\tools\admin-credential.env`. No password is documented. A pre-existing ignored `.zcode\local\admin-credential.env` was left untouched; a new credential copy was not made. If local browser sign-in is needed, have the user enter credentials directly in the browser.
- No production site access, account reset, routine cache clearing/reinstall, APP_KEY regeneration, commit, push, or deployment.

## Current verified state

- The worktree is intentionally uncommitted; no commit, push, deployment, or history rewrite was made. `todo.md` was refreshed for this handoff.
- Local server: `http://127.0.0.1:8098`, previously verified HTTP 200. The install's addon and theme paths resolve to this checkout.
- Baseline before implementation: **57 tests / 3,226 assertions** (PHP 8.4.28 / PHPUnit 12.5.14).
- Current full addon run: **85 tests / 3,458 assertions, passing** after the Website-page fatal fix. Full Node suite: **16/16 passing**. PHP lint for changed files: no failures. `git diff --check` passes (Git also emits line-ending normalization warnings). The local server responds HTTP 200; the admin Website route redirects to sign-in instead of returning a 500, and `Settings::page()` reads the existing 11-section stored page through the real app.
- Fixed `Undefined array key "bg_fit"` on `/admin/cloudzy/website`: legacy sections without newer background/layout keys now receive validated defaults; a regression test covers the minimal legacy document.
- Browser evidence supplied by the user: a screenshot clarified the tour needed a visible connection from its card to the device-width controls, not just a target ring. Implemented per-step scrolling, spotlight plus a brand-colored arrow connector from card to target, scroll/resize repositioning, hidden-target skipping, accessible descriptions, and click-through interaction; full Node tests pass 15/15. Browser visual recheck remains deferred.
- Implemented work in this checkout includes the parser-based rich-HTML sanitizer; preview token filtering; bounded/transactional import handling and chunked setting storage; page revisions; template append and section preset correction; form POST behavior; editor viewport/tour/motion work; saved page/section Library and exports; theme-wide decoration; client auth views/core fallback; and structured canvas style filtering now added in the iframe.
- Confirmed gaps: Library apply/load still does not hand a draft into the editor (the required `WebsiteController.php` write was denied); section/page load is not undoable. Save responses now keep concurrent edits dirty; text inputs have distinct coalescing IDs; History restore asks before discarding draft changes. Media delete controls were removed because there is no confirmed reference-checking server endpoint; endpoint work was denied, so deletion is unavailable. Image repeater picker/upload/copy controls are present, but new image caption/link/fit/dimension metadata is not yet rendered in the public widget because the renderer write was denied on safety review. Other promised widget options/presets remain incomplete.
- Browser interaction is deferred per user direction; Browser Use has no connected instance and activation was denied. The shared preview canvas is not being controlled. No MySQL/MariaDB listener was present for encrypted-row integration testing.
- Credential copying is not needed: the user confirmed the local server is already usable. No credential was copied or read; the pre-existing ignored `.zcode\local\admin-credential.env` was left untouched.

## Corrected scope: all seven workstreams

- [x] Audit current implementation, establish the baseline, and reconcile stale handoff claims.
- [ ] Safety/data integrity. **Implemented:** parser-based HTML allowlist sanitizer; preview token filtering; structured allowlisted canvas style policy with expected-parent/origin checks; typed/bounded imports, transactional writes, legacy reads, revisions and bounded chunk storage. **Remaining:** real MySQL/MariaDB encrypted-row integration; no post-final-asset full PHPUnit rerun (permission denied; do not retry without user authorization).
- [ ] Website builder. **Implemented:** safe template append/replace ID regeneration and limits; corrected media/text columns; added logo-strip, gallery, video-feature and contact/info presets; contact/newsletter POST contracts; viewport/tour/motion work; media loading empty/populated/error states. The tour issue is fixed: each step scrolls to and spotlights its target, repositions on scroll/resize, skips hidden targets, preserves ARIA labels, and leaves page controls clickable (focused test passes; browser recheck deferred). **Implemented since the prior pass:** save responses preserve concurrent edits as dirty; fields get per-control coalescing identities; History restore confirms before dropping unsaved editor changes. Gallery/logo repeater items now have upload/media picker/copy-path affordances. **Remaining:** saved page/section load into an undoable editor draft (the `WebsiteController.php` write was denied); public image renderer wiring for new caption/link/fit/dimension fields was denied on URL-safety review, so those fields are not fully functional; other promised widget options; confirmed media deletion endpoint (denied because proposed endpoint lacked explicit confirmation—do not retry without user request).
- [ ] Pages/sections/History. **Implemented:** saved page/section Library UI/routes, versioned export/import, expanded full backups and confirmation UI. **Remaining:** load-to-editor as an undoable draft, revision preview, and browser validation; current Library actions honestly report the editor wiring gap.
- [x] First-run tour target focus. Fixed the reported issue: each step scrolls to and spotlights its control, updates on scroll/resize, skips hidden targets, restores ARIA descriptions, and leaves target controls clickable. Focused Node test passes; browser visual recheck is deferred.
- [x] Theme-wide decoration code path and focused tests: Default/None/Contour-Swirl/Aurora/Mesh/Orbs/Grid/Glow/Noise, legacy `swirl`, independent section decorations, public/client/auth/head/preview flow and dark-mode cascade; browser accessibility/responsive validation remains.
- [x] Split-screen client auth views for login/register/forgot/reset with preserved PNLCS flow and safe fallback; focused view tests pass. Browser mode/2FA and synthetic-submission tests remain deferred.
- [ ] Verification/handoff. **Recent verified:** PHPUnit 83 tests / 3,427 assertions passed before the last helper asset wiring; current Node suite 13/13; PHP lint 85 files; JS syntax 9 files; helper asset endpoint 200; `git diff --check` passes. The follow-up PHPUnit run was denied by permissions. Browser and MySQL/MariaDB integration remain deferred/unavailable.

## Local commands

Start server from PowerShell:

```powershell
Set-Location 'C:\Users\moran\AppData\Local\Temp\pnlcs-upstream-1370\repo'
& 'C:\Users\moran\AppData\Local\Temp\pnlcs-audit-1370\php84\php.exe' artisan serve --host=127.0.0.1 --port=8098
```

Run the addon suite:

```powershell
Set-Location 'C:\Users\moran\.kiro\crew\workspace\pnlcs-themes-plugins\modules\Addons\CloudzyStudio'
& 'C:\Users\moran\AppData\Local\Temp\pnlcs-audit-1370\php84\php.exe' 'C:\Users\moran\AppData\Local\Temp\pnlcs-upstream-1370\repo\vendor\bin\phpunit' --no-configuration --bootstrap 'C:\Users\moran\AppData\Local\Temp\pnlcs-upstream-1370\repo\vendor\autoload.php' tests
```

Run `php -l` on changed PHP files and `node --check` on changed JavaScript files. Use a fresh local browser tab/current assets for end-to-end testing. Never send real mail or external subscription data; never reset the existing admin account. Verify and back up local install data before any necessary recovery action.
