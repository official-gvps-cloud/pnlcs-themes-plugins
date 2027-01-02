# Repository guidance — local PNLCS 1.40.0

## Delegation for every task

- Delegation goes through ZCode's **Agent** tool. The main agent plans
  the work and delegates implementation. An explicit user routing choice
  always takes priority over these defaults.
- Defaults: `Code-Implementation` for coding and multi-step tasks,
  `Explore` (read-only) for codebase research and broad searches.
- Use specialists selectively, no mandatory fanout: `Architecture-Analysis`
  (architecture/planning), `architecture-critic` (adversarial design
  review), `Debugging-QA` (diagnosing and resolving errors,
  verification), `Documentation` (technical docs), `Test-Engineer`
  (writing/running tests), `code-simplifier` (maintainability),
  `security-auditor` (defensive audit/dependencies).
- Give the implementing agent the objective, package boundaries,
  acceptance criteria and relevant tests. Keep parallel assignments in
  separate files.
- The main agent reviews the changes and independently re-verifies them
  in the local runtime before reporting success. Never take a sub-agent's
  word for its own work: re-run lint, tests, archive inspection and
  review the diffs before reporting success.
- Every implementing agent must create and maintain a TodoWrite task
  list for its assignment, marking items in progress and completed as it
  works, and report progress against that list in its final report. If a
  running agent stops tracking its list, send it a direct correction
  message.
- Agents run in the background and notify on completion — never predict a
  pending agent's results. Plan new work with
  `EnterPlanMode`/`ExitPlanMode`; browser verification uses the
  `browser-use:control-browser` skill (`mcp__node_repl__js`, in-app
  browser).

## Durable guidance lives in this file

- This `AGENTS.md` is the durable project guidance, tracked in Git: when
  the user asks to remember something, or states a durable preference or
  correction, record it here in the same session so it survives across
  sessions. Never store provider API keys, database passwords or
  chat/session ids in it; record only which local config or env file
  holds them. Do not invent or reference memory tools that do not exist.
- The user handles every commit personally. Never stage, commit, push
  or upload on their behalf; prepare the worktree and report, then let
  the user commit. CORRECTION 2026-12-31 (cost the v1.1.0 zips their
  first push): "prepare the worktree" means **never leave new files
  untracked without saying so**. Git only commits files it already
  tracks, so a plain commit silently drops brand-new files (`dist/*.zip`,
  new sources). After packaging or adding files, state explicitly which
  paths are untracked and need `git add`; when the user tells you to
  commit/push ("do it") that instruction overrides the rule above — run
  `git add -A` → commit → push yourself and report the sha. If the
  Mimosa commit gate refuses `git commit` (it blocks while the project
  has high findings — currently false positives on `$shell->exec()`
  test-double calls in `modules/Servers/Linode/tests/LinodeShellTest.php`),
  say so in one line and hand the commit back immediately; do not
  investigate or route around it.

## Web research and connected apps

- A Composio MCP server is connected. Use it for live web
  data and external-app lookups (web search, page scraping, news, maps and
  1,000+ apps such as GitHub or Gmail) before falling back to generic
  fetch/search tools: call `COMPOSIO_SEARCH_TOOLS` first, then use the
  returned tool.
- Note the cost of paid Composio runs in the reply, and confirm before
  sending, deleting or bulk external actions.

## What is in this repo

`pnlcs-themes-plugins` (GitHub `official-gvps-cloud/pnlcs-themes-plugins`,
branch `main`) holds drop-in PNLCS packages plus their versioned release
archives:

| Package | Local source | Installs to | Release repo under `official-gvps-cloud/` |
|---|---|---|---|
| Linode (Akamai) server module | `modules/Servers/Linode/` | `modules/Servers/Linode` | `linode-server-module` |
| SSL Nav Visibility addon | `modules/Addons/SslNavVisibility/` | `modules/Addons/SslNavVisibility` | `ssl-nav-visibility-addon` |
| Cloudzy Studio addon | `modules/Addons/CloudzyStudio/` | `modules/Addons/CloudzyStudio` | `CloudzyStudio` |
| Checkout Credit addon | `modules/Addons/CheckoutCredit/` | `modules/Addons/CheckoutCredit` | `checkout-credit-addon` |
| Cloudzy theme | `themes/cloudzy/` | `themes/cloudzy` | `cloudzy` |
| Packaged installs | `dist/*.zip` | per release | this repo (`pnlcs-themes-plugins`) |
| Packaging scripts | `tools/package-cloudzy.*`, `tools/package-linode.*`, `tools/package-addon.*` | - | - |

This repo is the local development monorepo. Build the versioned ZIPs in `dist/`, then the user uploads each archive to its corresponding package repo above (never to unrelated `official-gvps-cloud/skypanelv2` or `panel`). Do not push, upload or commit unless explicitly asked.

Linode declares itself in `pnlcs.json`, Cloudzy in `theme.json`, and the three addons register through their module class (no manifest). Every package has its own `README.md`, views/assets and tests; read the package-level README before changing it. `dist/` keeps one ZIP per version, never a replaced file.

## Package and runtime boundaries

- This repo contains PNLCS themes, addons and server modules. Keep changes in
  their package source folders; do not edit PNLCS core.
- Windows PHP Studio PHP 8.4 is at
  `%USERPROFILE%\.studio\php-bin\8.4.24-studio-2\`; use its `php.exe` when PHP
  is not on `PATH`.
- The local PNLCS 1.40.0 runtime is
  `$HOME/.cache/zcode/pnlcs-dev-latest/repo` (Windows:
  `%USERPROFILE%\.cache\zcode\pnlcs-dev-latest\repo`). Check `repo/VERSION`;
  keep this path stable through future upgrades. For source sync, copy
  only the relevant package folders into the runtime; never use mirror/delete
  sync, overwrite `.env`, or replace runtime data/dependencies.
- Database ports are not interchangeable: MariaDB **3307** is the existing
  local development instance; use the isolated MariaDB **3308** for PHPUnit
  runs. Do not point PHPUnit at 3307 or any non-test database. Linode's
  default `phpunit.xml` uses in-memory SQLite, but PNLCS core migrations
  issue MySQL-specific `SHOW INDEX` SQL that SQLite cannot execute; use the
  isolated MariaDB test configuration where those migrations are needed.
  Never patch core migrations in this repository to work around that
  incompatibility.
- If the **3308** credentials are unavailable, start a disposable MariaDB on
  another free port (for example **3309**) with its own data directory under
  `$base\tmp`, create only the test database and a limited test user there,
  run PHPUnit with process-only environment variables, then stop that
  process and delete the data directory. Never leave the disposable
  instance running and never reuse it for the development app.
- The scratch `$base\mariadb-scratch-data\my.ini` was fixed on 2026-12-31 and now points at the `.cache\zcode` tree (port 3308); still verify it before relying on port 3308.
- Local dev MariaDB credentials live in `$base\tmp\mariadb-dev-credentials.env`; never copy them into the repo.
- Other test coverage includes Cloudzy Studio PHPUnit and JavaScript tests,
  plus SSL Nav Visibility and Checkout Credit checks. Run only the relevant
  suite and follow its package-level instructions; do not run tests against
  a live or shared DB.
- Packaging creates versioned ZIPs under `dist/`. Never overwrite an existing
  archive: bump the package version and create a new filename. Keep ZIP entry
  paths forward-slash separated and exclude local state/dependencies
  (`.mimosa`, `.git`, `node_modules`, PHPUnit caches).
- Never copy provider API keys or database passwords into the repo. Avoid
  changing servers, databases, or runtime state unless explicitly requested.

## Local admin login (this PC only)

- `http://127.0.0.1:8098/admin/login` — username `admin`, password `verify-2026`.
- Use only on the exact loopback origin above. Never reset the password to
  run tests. Kept in this tracked file by the user's explicit choice.
- A real Linode account is connected. Use mocked API calls for tests and
  never provision, modify or delete real resources while testing.

## PowerShell quick start (from this Git workspace)

```powershell
$src = (Get-Location).Path
$base = "$HOME\.cache\zcode\pnlcs-dev-latest"
$app = "$base\repo"
$php = "$HOME\.studio\php-bin\8.4.24-studio-2\php.exe"
$opts = @('-d',"sys_temp_dir=$base\tmp",'-d','memory_limit=1G')
& $php -v
Get-Content "$app\VERSION"
Get-NetTCPConnection -State Listen -LocalPort 8098,3307,3308 -ErrorAction SilentlyContinue
```

Reuse running services. If the development DB is down, start MariaDB from
Git Bash with `bash ~/.cache/zcode/pnlcs-dev-latest/start-mariadb.sh` — from
PowerShell invoke Git Bash explicitly
(`& 'C:\Program Files\Git\bin\bash.exe' "$base\start-mariadb.sh"`), because a
bare `bash` in PowerShell resolves to WSL. If 8098 is free, run in a separate
PowerShell process with the variables above:

```powershell
Set-Location $app
& $php @opts artisan serve --host=127.0.0.1 --port=8098
```

## Windows specifics for this PC (verified 2026-12-31)

- `C:\Users\moran\.cache\zcode` carries a `Low Mandatory Level` integrity
  label (`icacls C:\Users\moran\.cache\zcode /setintegritylevel (OI)(CI)L`);
  MariaDB cannot create files in its datadir without it. If a future
  move/new folder makes `mariadbd` fail with `Errcode: 13 "Permission denied"`,
  re-apply that label.
- `php artisan pnlcs:update` (PNLCS's own updater) needs Windows **Developer
  Mode** ON (the release package ships one symlink, `public/themes → ../themes`,
  and Windows refuses symlinks without it) and must run with Windows bsdtar
  first on PATH, because Git's GNU tar cannot parse `C:\` archive paths:
  `export PATH="/c/Users/moran/.cache/zcode/pnlcs-dev-latest/tmp/tools:$PATH"`
  (a copy of `C:\Windows\System32\tar.exe` lives in `tmp\tools`). Run it with
  process-only `MAIL_MAILER=log` so its completion notification can never leave
  the machine. `php artisan pnlcs:update <version> -v --check` is read-only.
- Plan mode blocks Bash beyond trivially read-only commands (use Read/Explore
  agents); the Mimosa PreToolUse hook blocks Bash writes to source files (use
  Write/Edit) and sometimes misreads greps on PHP files as writes (use Read).

## Local PNLCS 1.40.0 cron / scheduler (PHP Studio, Windows)

The web server, scheduler and PHPUnit use the same upgraded 1.40.0 code in
`$app`. Keep the existing `pnlcs-dev-latest` path. The authoritative version
is `(Get-Content "$app\VERSION" -Raw).Trim()`, not the folder suffix.
PNLCS defines jobs in `$app\routes\console.php`. The long-running command is
`artisan schedule:work`; `schedule:run` only checks once. Use the quick-start
variables above in a fresh PowerShell process, with development MariaDB on
3307 running and no PHPUnit DB overrides. Check pending jobs before starting:
this runtime has real provider credentials. Only start when authorized.

```powershell
$running = Get-CimInstance Win32_Process -Filter "Name='php.exe'" |
    Where-Object { $_.CommandLine -match 'artisan\s+schedule:work' }
if ($running) {
    $running | Select-Object ProcessId,CommandLine
} else {
    $env:Path = "$(Split-Path $php);$env:Path"
    $env:TEMP = $env:TMP = "$base\tmp"
    $log = "$base\logs\schedule-$(Get-Date -Format yyyyMMdd-HHmmss)"
    $worker = Start-Process -FilePath $php -WorkingDirectory $app `
        -ArgumentList ($opts + @('artisan','schedule:work','--no-ansi','--no-interaction')) `
        -WindowStyle Hidden -RedirectStandardOutput "$log.log" `
        -RedirectStandardError "$log.err.log" -PassThru
    $worker.Id
}
```

Check `$base\logs\schedule-*.log` and `.err.log` for the next minute's
`DONE` or `FAIL` entries. This process must be restarted after a reboot.
For a requested restart, verify the exact local scheduler PID, stop just
that PID and rerun the block. Leave the web server and other PHP apps alone.
`$base\start-queue.sh` runs a standalone database queue worker only. The
scheduler already runs `queue:work` every minute; avoid duplicate workers.

## Sync and check

Edit here first. Compare with the runtime before copying to avoid losing
local changes. Example for one file (repeat for each changed file, including
tests and new views; create missing parent directories):

```powershell
$file = 'modules\Servers\Linode\hooks.php'
Copy-Item -LiteralPath "$src\$file" -Destination "$app\$file"
Get-FileHash "$src\$file","$app\$file"
& $php @opts -l "$src\$file"
```

The runtime serves theme assets from both `$app\themes\cloudzy` and
`$app\public\themes\cloudzy`: copy changed theme CSS/JSON/views to both, or
the browser keeps the old file. After copying Blade views run
`& $php @opts artisan view:clear` from `$app`.

Check `http://127.0.0.1:8098/client/store/configure/linode-vps` in both
schemes. Use the module-managed OS group and the custom Hostname field.
Debian 12 has no surcharge. Leave the old test group “Linode options”
unlinked. VPS products do not offer domains. Stop at cart/checkout.
The runtime's `vendor/` is the stock copy shipped in the release package
plus dev dependencies restored with `composer install` (the package ships
production-only; PHPUnit/pest/mockery come from the dev install). No local
vendor patches are needed on this PC (verified 2026-12-31: stock Laravel
passes `view:cache`).

## Tests and releases

- From `$src`: `node --test modules/Addons/CloudzyStudio/tests/*.test.cjs`,
  `node --test themes/cloudzy/tests/*.test.cjs` (set `PNLCS_ROOT` to a
  PNLCS install containing `vendor/autoload.php` or rendered tests are
  skipped) and `git diff --check`. PHP lint alone cannot check compiled
  Blade. Baseline on 2026-12-31 against the PNLCS 1.40.0 runtime: Cloudzy
  Studio PHPUnit 312 tests / 6,033 assertions; SSL Nav Visibility 23 / 72
  (together 335 / 6,105); combined Node 132 tests (Studio 88 + theme 44).
  Linode was last measured 2026-12-30 on 1.38.0: 271 tests / 1,424
  assertions (disposable MariaDB). These will move as tests are added. Hero-globe and other theme asset query versions are read from
  `theme.json` (`asset_version`), so the old view-vs-test version drift
  class is closed.
- From `$app\modules\Addons\CloudzyStudio` or `$app\modules\Addons\SslNavVisibility`:
  `& $php @opts ../../../vendor/bin/phpunit -c phpunit.xml --do-not-cache-result`.
  Use a fresh process with no inherited DB overrides and no cached Laravel config.
- Linode uses `RefreshDatabase` (destructive). In a separate shell verify
  `bootstrap/cache/config.php` is absent under `$app`, then set process-only
  `APP_ENV=testing`, `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3308`,
  `DB_DATABASE=pnlcs_linode_test`, `DB_USERNAME=pnlcs_linode` and `DB_PASSWORD`
  from local scratch credentials. Verify the DB and port before using the same
  PHPUnit command from `$app\modules\Servers\Linode`. If missing, ask for
  scratch access or use the disposable instance described above. The scratch
  data directory is `$base\mariadb-scratch-data`.
- CheckoutCredit: follow `modules/Addons/CheckoutCredit/tests/checkout.php` with a fresh disposable `checkout_<10 lowercase hex>` DB and matching dedicated user on the test MariaDB instance, empty `servers`/`jobs`/`orders`/`failed_jobs`, fixture rows (`client 1`, `Panelica product 1`, `currencies`, `pricing`, `product_groups`), uncached config and DB credentials in the environment; run it from the PNLCS root. It mutates fixtures, so discard the DB afterwards. The old helper outside this repo (`$base\check-credit-checkout.php`, which clones `pnlcs_dev` on `3307` via `$base\tmp\mariadb-dev-credentials.env` and drops its scratch DB/user in `finally`) has incomplete coverage (no fraud case).
- `tools/package-cloudzy.ps1` (also `.sh`) builds the Cloudzy theme and Cloudzy Studio ZIPs, `tools/package-linode.*` builds the Linode module, and `tools/package-addon.*` builds either small addon. They read versions from `theme.json` / `CloudzyStudioModule::getVersion()` / `pnlcs.json` / `<Addon>Module::getVersion()` (all overridable) and refuse to overwrite archives; they exclude `.mimosa`, `.git`, `node_modules` and `.phpunit.cache`. Naming: the Cloudzy and Linode scripts emit `cloudzy-theme-v<version>.zip` / `cloudzy-studio-v<version>.zip` / `linode-server-module-v<version>.zip` (with the `v`, matching the checked-in 1.0.1/1.0.2 archives); `tools/package-addon.*` emits `ssl-nav-visibility-addon-<version>.zip` / `checkout-credit-addon-<version>.zip` without the `v`, matching the checked-in addon archives. Always check names before uploading. For Linode follow `modules/Servers/Linode/test-suite.md`, prefix `Linode/`, exclude `.mimosa`. SSL Nav Visibility is packaged with its `SslNavVisibility/` folder and Checkout Credit with its `CheckoutCredit/` folder. Verify the manifest and ZIP contents. Never deploy, push, upload or commit by default; release uploads go to the package repos listed above.
- Before reporting or choosing a package version, verify the latest published GitHub Release through the connected GitHub account for the corresponding `official-gvps-cloud/<repo>` in the mapping above; cross-check tags as needed. Distinguish published releases from local or otherwise untracked builds, and do not present a build as published unless confirmed.
