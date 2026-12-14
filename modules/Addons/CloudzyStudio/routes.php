<?php

use Illuminate\Support\Facades\Route;
use Modules\Addons\CloudzyStudio\Http\Controllers\AppearanceController;
use Modules\Addons\CloudzyStudio\Http\Controllers\AssetController;
use Modules\Addons\CloudzyStudio\Http\Controllers\BrandingController;
use Modules\Addons\CloudzyStudio\Http\Controllers\LayoutsController;
use Modules\Addons\CloudzyStudio\Http\Controllers\LooksController;
use Modules\Addons\CloudzyStudio\Http\Controllers\OverviewController;
use Modules\Addons\CloudzyStudio\Http\Controllers\PagesController;
use Modules\Addons\CloudzyStudio\Http\Controllers\ToolsController;

/*
 * Public assets: ordinary CSS/JS for the Cloudzy theme and the Studio screens.
 * They carry no data, so they do not need a signed-in admin to be fetched.
 */
Route::middleware('web')
    ->get('cloudzy-studio/assets/{asset}', AssetController::class)
    ->where('asset', '[a-z]+\.(css|js)')
    ->name('cloudzy.asset');

/*
 * Admin screens. The same guards the admin area uses: an authenticated staff
 * account, a completed 2FA challenge and the settings permission.
 */
Route::middleware(['web', 'admin.auth', 'admin.2fa', 'admin.permission:manage_settings'])
    ->prefix('admin/cloudzy')
    ->name('cloudzy.admin.')
    ->group(function () {
        Route::get('/', [OverviewController::class, 'index'])->name('overview');
        Route::post('setup', [OverviewController::class, 'setup'])->name('setup');

        Route::get('appearance', [AppearanceController::class, 'index'])->name('appearance');
        Route::post('appearance', [AppearanceController::class, 'update'])->name('appearance.update');
        Route::post('appearance/reset', [AppearanceController::class, 'reset'])->name('appearance.reset');

        Route::get('layouts', [LayoutsController::class, 'index'])->name('layouts');
        Route::post('layouts', [LayoutsController::class, 'update'])->name('layouts.update');

        Route::get('branding', [BrandingController::class, 'index'])->name('branding');
        Route::post('branding', [BrandingController::class, 'update'])->name('branding.update');

        Route::get('pages', [PagesController::class, 'index'])->name('pages');
        Route::get('pages/{page}', [PagesController::class, 'edit'])->name('pages.edit')->where('page', '[a-z0-9._-]+');
        Route::post('pages/{page}', [PagesController::class, 'update'])->name('pages.update')->where('page', '[a-z0-9._-]+');
        Route::post('pages/{page}/reset', [PagesController::class, 'reset'])->name('pages.reset')->where('page', '[a-z0-9._-]+');
        Route::get('pages/{page}/preview', [PagesController::class, 'preview'])->name('pages.preview')->where('page', '[a-z0-9._-]+');
        Route::get('pages/{page}/revisions', [PagesController::class, 'revisions'])->name('pages.revisions')->where('page', '[a-z0-9._-]+');
        Route::post('pages/{page}/revisions/{revision}/restore', [PagesController::class, 'restore'])->name('pages.restore')->where('page', '[a-z0-9._-]+')->whereNumber('revision');

        Route::get('looks', [LooksController::class, 'index'])->name('looks');
        Route::post('looks', [LooksController::class, 'store'])->name('looks.store');
        Route::post('looks/{look}/apply', [LooksController::class, 'apply'])->name('looks.apply');
        Route::post('looks/{look}/delete', [LooksController::class, 'destroy'])->name('looks.destroy');
        Route::get('looks/{look}/export', [LooksController::class, 'export'])->name('looks.export');
        Route::post('looks/import', [LooksController::class, 'import'])->name('looks.import');

        Route::get('tools', [ToolsController::class, 'index'])->name('tools');
        Route::get('tools/export', [ToolsController::class, 'export'])->name('tools.export');
        Route::post('tools/import', [ToolsController::class, 'import'])->name('tools.import');
        Route::post('tools/reset', [ToolsController::class, 'reset'])->name('tools.reset');
    });
