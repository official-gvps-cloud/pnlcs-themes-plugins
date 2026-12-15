<?php

use Illuminate\Support\Facades\Route;
use Modules\Addons\CloudzyStudio\Http\Controllers\AssetController;
use Modules\Addons\CloudzyStudio\Http\Controllers\BrandingController;
use Modules\Addons\CloudzyStudio\Http\Controllers\LibraryController;
use Modules\Addons\CloudzyStudio\Http\Controllers\StyleController;
use Modules\Addons\CloudzyStudio\Http\Controllers\WebsiteController;

/*
 * Public assets: ordinary CSS/JS for the Studio screens. They carry no
 * data, so they do not need a signed-in admin to be fetched.
 */
Route::middleware('web')
    ->get('cloudzy-studio/assets/{asset}', AssetController::class)
    ->where('asset', '[a-z]+\.(css|js)')
    ->name('cloudzy.asset');

/*
 * Admin screens. The same guards the admin area uses: an authenticated staff
 * account, a completed 2FA challenge and the settings permission.
 *
 * The overview route keeps its 1.0 name (cloudzy.admin.overview) because
 * the addon menu entries point at it; it now shows the Style Builder.
 */
Route::middleware(['web', 'admin.auth', 'admin.2fa', 'admin.permission:manage_settings'])
    ->prefix('admin/cloudzy')
    ->name('cloudzy.admin.')
    ->group(function () {
        Route::get('/', [StyleController::class, 'index'])->name('overview');

        // Style Builder
        Route::post('style', [StyleController::class, 'save'])->name('style.save');
        Route::post('style/reset', [StyleController::class, 'reset'])->name('style.reset');
        Route::post('style/tokens', [StyleController::class, 'tokens'])->name('style.tokens');
        Route::get('preview/{page}', [StyleController::class, 'preview'])->name('style.preview')->where('page', '[a-z]+');

        // Website (public homepage builder)
        Route::get('website', [WebsiteController::class, 'index'])->name('website');
        Route::post('website/sections', [WebsiteController::class, 'storeSection'])->name('website.sections.store');
        Route::post('website/sections/reorder', [WebsiteController::class, 'reorder'])->name('website.sections.reorder');
        Route::post('website/sections/{slug}', [WebsiteController::class, 'updateSection'])->name('website.sections.update')->where('slug', '[a-z0-9-]+');
        Route::post('website/sections/{slug}/delete', [WebsiteController::class, 'destroy'])->name('website.sections.destroy')->where('slug', '[a-z0-9-]+');
        Route::get('website/sections/{slug}/content', [WebsiteController::class, 'content'])->name('website.sections.content')->where('slug', '[a-z0-9-]+');
        Route::post('website/sections/{slug}/content', [WebsiteController::class, 'contentSave'])->name('website.sections.content.save')->where('slug', '[a-z0-9-]+');

        // Brand
        Route::get('brand', [BrandingController::class, 'index'])->name('brand');
        Route::post('brand', [BrandingController::class, 'update'])->name('brand.update');

        // Library
        Route::get('library', [LibraryController::class, 'index'])->name('library');
        Route::post('library/styles', [LibraryController::class, 'save'])->name('library.styles.save');
        Route::post('library/styles/apply', [LibraryController::class, 'apply'])->name('library.styles.apply');
        Route::post('library/styles/delete', [LibraryController::class, 'delete'])->name('library.styles.delete');
        Route::post('library/styles/import', [LibraryController::class, 'importStyle'])->name('library.styles.import');
        Route::get('library/styles/export', [LibraryController::class, 'exportStyle'])->name('library.styles.export');
        Route::get('library/export', [LibraryController::class, 'exportAll'])->name('library.export');
        Route::post('library/import', [LibraryController::class, 'importAll'])->name('library.import');
        Route::post('library/reset', [LibraryController::class, 'reset'])->name('library.reset');
    });
