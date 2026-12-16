# TODO

Status after the 2026-12-16 session (Rounds 1-4 of the Website builder overhaul).

## Done

### Round 1 - builder UX overhaul (shipped earlier, 46 tests green at the time)
- Builder shell: sticky bar with saved/dirty status pill, one device switch, Edit/Preview toggle, undo/redo, More menu, Save; left tabs Widgets / Sections / Layers; inspector with breadcrumb, Content/Style tabs, preset chips and a collapsible Advanced panel (colour, typography, 4-side spacing box, dimensions, shadow/opacity, hover, reset all); widget hover toolbar, drop-target feedback, preview mode.
- Style model: sanitized per-element `style` object rendered as `--czw-el-*` custom properties + guarded feature classes (no raw CSS from users).
- Fixed: undo/redo off-by-one, inert button-label inline edits, duplicate device switchers, stale dirty state after resets.

### Round 2 - widget & section depth
- `Support/Widgets.php` registry is the single source of truth for widget fields/labels/icons/categories; `Page::sanitizeProps()` is registry-driven; builder inspector renders from the registry JSON.
- 9 new widgets: gallery, testimonials, stats, logos, tabs, video (YouTube/Vimeo allowlist), pricing-compare, contact form, newsletter. Palette now lists 22 widget types in 3 groups.
- Section presets grew to 10 (added testimonials, stats band, two-column media+text, pricing comparison).
- Section extras: `overlap` flag.

### Round 3 - motion & decoration
- `Support/Motion.php` + `Support/Decor.php` whitelists; sections and widgets store `motion` / `decor`.
- Theme: `data-czw-motion` attributes, `website-motion.js` (IntersectionObserver, reduced-motion safe), keyframes/transition CSS; decorative layers `contour` (the old Stratosphere rings restored), `orbs`, `grid`, `glow`, `noise`.
- Builder Style tab: Motion and Decoration chip rows for sections and widgets.
- Theme asset version bumped to 1.2.0 everywhere it is hardcoded.

### Round 4 - templates, media, revisions
- `Support/PageTemplates.php` with 5 full-page templates; Templates tab in the builder (replace with confirm, undoable).
- `Support/Media.php` + `website/media` endpoint + media picker modal in the image inspector.
- Revisions: save snapshots the previous page (`Settings::pushPageRevision`), History popover in the builder bar with restore/delete, endpoints `website/revisions*`.
- Saved-pages library helpers in `Settings` (`savePageToLibrary`, `pageFromLibrary`, `deletePageFromLibrary`).

### Infrastructure
- Local PNLCS install repaired after a TEMP cleanup wiped `vendor/`, 2042 core files, `.env`, `public/build` and `php.ini`:
  - recreated `php.ini` for the bundled PHP 8.4,
  - reinstalled composer dependencies and dumped the autoloader,
  - restored missing core files from the pristine 1.37.0 zip,
  - regenerated `.env` with a fresh `APP_KEY`,
  - rebuilt frontend assets with `npm install && npm run build`.
- The old `APP_KEY` was lost, so the previously encrypted Cloudzy Studio settings (style/page/branding/...) in the local DB were unreadable and were cleared. Admin and client accounts survived.

### Tests
- Addon suite: **54 tests, 3206 assertions, all green** (`WidgetsTest` added: registry shape, defaults, new widgets survire sanitize, video URL gate, motion/decor whitelists, section preset and page template validity).

## Still to do

- [ ] Media picker modal: opened and hit `website/media`, but the item list render was not confirmed in the browser (zero items shown, "Loading..." still visible at the time of the last check). Re-verify after a hard asset refresh; check the fetch response rendering path in `openMediaPicker()`.
- [ ] Template insertion in the browser: not yet exercised end to end (button count = 5 confirmed).
- [ ] Motion/decor on the canvas: the saved document and the public page show them correctly (1 contour section, motion enabled), but the canvas read right after a click returned stale data because the canvas iframe reloads. Re-check on a fresh canvas.
- [ ] History popover: rows render after a hard refresh; verify restore and delete actions.
- [ ] Full regression pass in the browser for all of the above on a clean tab (stale cached `page-builder.js` caused several false failures this session - always hard-refresh the asset first).
- [ ] Library screen integration for saved pages (the `LibraryController` page save/apply/export/import UI) is not built yet; only the `Settings` helpers exist.
- [ ] Theme-wide decorative background setting (`Style.php` input + `Head::client()` emission) was planned but not implemented; only per-section decorations exist.
- [ ] Commit the work (all changes are uncommitted).
