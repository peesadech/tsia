<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\IllustratorController as AdminIllustratorController;
use App\Http\Controllers\Admin\IllustratorWorkController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IllustratorController;
use App\Http\Controllers\PageController;

// Root redirect to default locale
Route::get('/', function () {
    return redirect('/' . (session('locale', config('app.locale', 'en'))));
});

// Public Routes with locale prefix
Route::prefix('{locale}')
    ->where(['locale' => 'en|th'])
    ->middleware('set.locale')
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/concept', [PageController::class, 'concept'])->name('concept');
        Route::get('/illustrators', [IllustratorController::class, 'index'])->name('illustrators.index');
        Route::get('/illustrators/{illustrator:slug}', [IllustratorController::class, 'show'])->name('illustrators.show');
        Route::get('/illustrators/{illustrator:slug}/works/{workSlug}', [IllustratorController::class, 'work'])->name('illustrators.work');
        Route::get('/page/{page:slug}', [PageController::class, 'show'])->name('page.show');
    });

// Admin Auth Routes (no locale prefix)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('admin.guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('admin.auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('admins', AdminController::class);
        Route::resource('illustrators', AdminIllustratorController::class);
        Route::resource('works', IllustratorWorkController::class);
        Route::resource('banners', BannerController::class);
        Route::resource('pages', AdminPageController::class);

        // Gallery routes (nested under works)
        Route::get('works/{work}/galleries', [GalleryController::class, 'index'])->name('galleries.index');
        Route::post('works/{work}/galleries', [GalleryController::class, 'store'])->name('galleries.store');
        Route::put('galleries/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
        Route::delete('galleries/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');
        Route::post('galleries/reorder', [GalleryController::class, 'reorder'])->name('galleries.reorder');

        // Site Settings
        Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
});
