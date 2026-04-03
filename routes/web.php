<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\IllustratorController as AdminIllustratorController;
use App\Http\Controllers\Admin\IllustratorWorkController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PostCategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\ContentVersionController;
use App\Http\Controllers\Admin\PriceItemController;
use App\Http\Controllers\Admin\PriceCategoryController as AdminPriceCategoryController;
use App\Http\Controllers\Admin\PersonnelController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IllustratorController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\PersonnelPublicController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MemberTypeController;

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
        Route::get('/news', [NewsController::class, 'index'])->name('news.index');
        Route::get('/news/{post:slug}', [NewsController::class, 'show'])->name('news.show');
        Route::get('/prices', [PriceController::class, 'index'])->name('prices');
        Route::get('/personnel', [PersonnelPublicController::class, 'index'])->name('personnel');

        // Membership
        Route::get('/membership/register', [MembershipController::class, 'register'])->name('membership.register');
        Route::post('/membership/register', [MembershipController::class, 'store'])->name('membership.store');
        Route::get('/membership/register/success', [MembershipController::class, 'success'])->name('membership.success');
        Route::get('/members', [MembershipController::class, 'directory'])->name('members.directory');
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
        Route::post('banners/{banner}/toggle', [BannerController::class, 'toggle'])->name('banners.toggle');
        Route::post('banners/reorder', [BannerController::class, 'reorder'])->name('banners.reorder');
        Route::resource('pages', AdminPageController::class);

        // Gallery routes (nested under works)
        Route::get('works/{work}/galleries', [GalleryController::class, 'index'])->name('galleries.index');
        Route::post('works/{work}/galleries', [GalleryController::class, 'store'])->name('galleries.store');
        Route::put('galleries/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
        Route::delete('galleries/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');
        Route::post('galleries/reorder', [GalleryController::class, 'reorder'])->name('galleries.reorder');

        // CMS Posts
        Route::resource('posts', PostController::class);
        Route::post('posts/{post}/duplicate', [PostController::class, 'duplicate'])->name('posts.duplicate');
        Route::post('posts/bulk-action', [PostController::class, 'bulkAction'])->name('posts.bulk-action');

        // Categories & Tags
        Route::resource('categories', PostCategoryController::class);
        Route::resource('tags', TagController::class);

        // Media Library
        Route::resource('media', MediaController::class)->only(['index', 'store', 'destroy']);
        Route::post('media/upload', [MediaController::class, 'upload'])->name('media.upload');

        // Page Sections (Hero, CTA, etc.)
        Route::resource('sections', PageSectionController::class);

        // Version History
        Route::get('versions/{type}/{id}', [ContentVersionController::class, 'index'])->name('versions.index');
        Route::post('versions/{version}/restore', [ContentVersionController::class, 'restore'])->name('versions.restore');

        // Members
        Route::get('members', [MemberController::class, 'index'])->name('members.index');
        Route::get('members/create', [MemberController::class, 'create'])->name('members.create');
        Route::post('members', [MemberController::class, 'store'])->name('members.store');
        Route::get('members/export', [MemberController::class, 'export'])->name('members.export');
        Route::post('members/bulk-action', [MemberController::class, 'bulkAction'])->name('members.bulk-action');
        Route::get('members/{member}', [MemberController::class, 'show'])->name('members.show');
        Route::get('members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
        Route::put('members/{member}', [MemberController::class, 'update'])->name('members.update');
        Route::post('members/{member}/approve', [MemberController::class, 'approve'])->name('members.approve');
        Route::post('members/{member}/reject', [MemberController::class, 'reject'])->name('members.reject');
        Route::post('members/{member}/suspend', [MemberController::class, 'suspend'])->name('members.suspend');
        Route::delete('members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');

        // Member Types
        Route::resource('member-types', MemberTypeController::class)->except(['show', 'create', 'edit']);
        Route::post('member-types/reorder', [MemberTypeController::class, 'reorder'])->name('member-types.reorder');

        // Personnel Management
        Route::resource('personnel', PersonnelController::class)->except(['show']);
        Route::post('personnel/{personnel}/toggle', [PersonnelController::class, 'toggle'])->name('personnel.toggle');
        Route::post('personnel/reorder', [PersonnelController::class, 'reorder'])->name('personnel.reorder');
        Route::post('personnel/bulk-action', [PersonnelController::class, 'bulkAction'])->name('personnel.bulk-action');

        // Departments
        Route::resource('departments', DepartmentController::class)->except(['show', 'create', 'edit']);
        Route::post('departments/reorder', [DepartmentController::class, 'reorder'])->name('departments.reorder');

        // Positions
        Route::resource('positions', PositionController::class)->except(['show', 'create', 'edit']);
        Route::post('positions/reorder', [PositionController::class, 'reorder'])->name('positions.reorder');

        // Price Management
        Route::resource('prices', PriceItemController::class)->except(['show']);
        Route::post('prices/{price}/toggle', [PriceItemController::class, 'toggle'])->name('prices.toggle');
        Route::post('prices/reorder', [PriceItemController::class, 'reorder'])->name('prices.reorder');
        Route::post('prices/bulk-action', [PriceItemController::class, 'bulkAction'])->name('prices.bulk-action');

        // Price Categories
        Route::resource('price-categories', AdminPriceCategoryController::class)->except(['show', 'create', 'edit']);
        Route::post('price-categories/reorder', [AdminPriceCategoryController::class, 'reorder'])->name('price-categories.reorder');

        // Social Links
        Route::post('social-links', [SocialLinkController::class, 'store'])->name('social-links.store');
        Route::put('social-links/{socialLink}', [SocialLinkController::class, 'update'])->name('social-links.update');
        Route::delete('social-links/{socialLink}', [SocialLinkController::class, 'destroy'])->name('social-links.destroy');
        Route::post('social-links/{socialLink}/toggle', [SocialLinkController::class, 'toggle'])->name('social-links.toggle');
        Route::post('social-links/reorder', [SocialLinkController::class, 'reorder'])->name('social-links.reorder');

        // Site Settings
        Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
});
