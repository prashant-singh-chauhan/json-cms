<?php

use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GlobalSettingController;
use App\Http\Controllers\Admin\JobOpeningController;
use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\LayoutBlockController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\PageStructureController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
 * Public site — mirrors the guide §2 sitemap. Static pages resolve to a CMS
 * page by identifier; {slug} routes are model-backed detail pages.
 */
Route::get('/', [PageController::class, 'home'])->name('home.page');

Route::get('/services', [PageController::class, 'byIdentifier'])->defaults('identifier', 'services-index')->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/portfolio', [PageController::class, 'byIdentifier'])->defaults('identifier', 'portfolio')->name('portfolio.index');
Route::get('/portfolio/{caseStudy:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/blog', [PageController::class, 'byIdentifier'])->defaults('identifier', 'blog')->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/about', [PageController::class, 'byIdentifier'])->defaults('identifier', 'about')->name('about');
Route::get('/process', [PageController::class, 'byIdentifier'])->defaults('identifier', 'process')->name('process');
Route::get('/careers', [PageController::class, 'byIdentifier'])->defaults('identifier', 'careers')->name('careers');
Route::get('/contact', [PageController::class, 'byIdentifier'])->defaults('identifier', 'contact')->name('contact');
Route::get('/privacy-policy', [PageController::class, 'byIdentifier'])->defaults('identifier', 'privacy-policy')->name('privacy-policy');
Route::get('/terms', [PageController::class, 'byIdentifier'])->defaults('identifier', 'terms')->name('terms');

Route::get('/lp/{slug}', [PageController::class, 'landing'])->name('lp.show');

// Lead capture + first-party analytics (fetch POSTs from the frontend).
Route::post('/inquiry', [InquiryController::class, 'store'])->middleware('throttle:20,1')->name('inquiry.store');
Route::post('/track', [AnalyticsController::class, 'track'])->middleware('throttle:60,1')->name('analytics.track');

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
})->name('robots');

// Generic CMS page by identifier — also the admin "Preview" target.
Route::get('/pages/{page:page_identifier}', [PageController::class, 'show'])->name('pages.show');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

/*
 * Admin dashboard. Every route in here requires a logged-in user whose
 * is_admin flag is true — see App\Http\Middleware\EnsureUserIsAdmin.
 */
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Pages
        Route::resource('pages', PageStructureController::class)->except('show');

        // Blocks — nested under a page to create, shallow thereafter.
        Route::get('blocks/reference', [LayoutBlockController::class, 'reference'])->name('blocks.reference');
        Route::get('pages/{page}/blocks/create', [LayoutBlockController::class, 'create'])->name('blocks.create');
        Route::post('pages/{page}/blocks', [LayoutBlockController::class, 'store'])->name('blocks.store');
        Route::get('blocks/{block}/edit', [LayoutBlockController::class, 'edit'])->name('blocks.edit');
        Route::put('blocks/{block}', [LayoutBlockController::class, 'update'])->name('blocks.update');
        Route::delete('blocks/{block}', [LayoutBlockController::class, 'destroy'])->name('blocks.destroy');
        Route::patch('blocks/{block}/toggle', [LayoutBlockController::class, 'toggle'])->name('blocks.toggle');
        Route::patch('blocks/{block}/move/{direction}', [LayoutBlockController::class, 'move'])
            ->whereIn('direction', ['up', 'down'])
            ->name('blocks.move');

        // Settings
        Route::get('settings', [GlobalSettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [GlobalSettingController::class, 'update'])->name('settings.update');
        Route::post('settings', [GlobalSettingController::class, 'store'])->name('settings.store');
        Route::delete('settings/{setting}', [GlobalSettingController::class, 'destroy'])->name('settings.destroy');

        // Media library
        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::put('media/{medium}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('media/{medium}', [MediaController::class, 'destroy'])->name('media.destroy');

        // Content modules (Phase 3)
        Route::resource('services', AdminServiceController::class)->except('show');
        Route::resource('tags', TagController::class)->except('show');
        Route::resource('case-studies', CaseStudyController::class)->except('show');
        Route::resource('posts', PostController::class)->except('show');
        Route::resource('job-openings', JobOpeningController::class)->except('show');

        // Inquiries inbox
        Route::get('inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/export', [AdminInquiryController::class, 'export'])->name('inquiries.export');
        Route::get('inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('inquiries/{inquiry}/status', [AdminInquiryController::class, 'updateStatus'])->name('inquiries.status');

        // Analytics summary
        Route::get('analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');

        // Navigation menus + items
        Route::get('navigation', [NavigationController::class, 'index'])->name('navigation.index');
        Route::post('navigation/menus', [NavigationController::class, 'storeMenu'])->name('navigation.menus.store');
        Route::delete('navigation/menus/{menu}', [NavigationController::class, 'destroyMenu'])->name('navigation.menus.destroy');
        Route::post('navigation/menus/{menu}/items', [NavigationController::class, 'storeItem'])->name('navigation.items.store');
        Route::get('navigation/items/{item}/edit', [NavigationController::class, 'editItem'])->name('navigation.items.edit');
        Route::put('navigation/items/{item}', [NavigationController::class, 'updateItem'])->name('navigation.items.update');
        Route::delete('navigation/items/{item}', [NavigationController::class, 'destroyItem'])->name('navigation.items.destroy');
        Route::patch('navigation/items/{item}/move/{direction}', [NavigationController::class, 'moveItem'])
            ->whereIn('direction', ['up', 'down'])
            ->name('navigation.items.move');
    });
