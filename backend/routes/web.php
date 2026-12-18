<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SyncController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Controllers\Site\ThemePageController;
use App\Http\Controllers\Site\TrendingController;
use App\Http\Controllers\Site\WatchController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('public.home');
Route::get('/themes', [ThemePageController::class, 'index'])->name('public.themes.index');
Route::get('/themes/{theme:slug}', [ThemePageController::class, 'show'])->name('public.themes.show');
Route::get('/trending', TrendingController::class)->name('public.trending');
Route::get('/watch/{youtubeId}', WatchController::class)->name('public.watch');
Route::view('/about', 'public.about')->name('public.about');
Route::get('/contact', [ContactController::class, 'show'])->name('public.contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('public.contact.store');
Route::get('/sitemap.xml', SitemapController::class)->name('public.sitemap');
Route::get('/robots.txt', fn () => response(
    "User-agent: *\nAllow: /\nSitemap: ".url('/sitemap.xml')."\n",
    200,
    ['Content-Type' => 'text/plain'],
))->name('public.robots');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

    Route::middleware(EnsureAdmin::class)->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('videos', [VideoController::class, 'index'])->name('videos.index');
        Route::post('videos/add-link', [VideoController::class, 'addLink'])->name('videos.add-link');
        Route::patch('videos/{video}', [VideoController::class, 'update'])->name('videos.update');
        Route::delete('videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');
        Route::post('videos/{video}/feature', [VideoController::class, 'toggleFeatured'])->name('videos.feature');
        Route::post('videos/{video}/hide', [VideoController::class, 'toggleHidden'])->name('videos.hide');

        Route::get('themes', [ThemeController::class, 'index'])->name('themes.index');
        Route::post('themes', [ThemeController::class, 'store'])->name('themes.store');
        Route::get('themes/{theme}', [ThemeController::class, 'show'])->name('themes.show');
        Route::patch('themes/{theme}', [ThemeController::class, 'update'])->name('themes.update');
        Route::post('themes/{theme}/videos', [ThemeController::class, 'videos'])->name('themes.videos');

        Route::post('sync', [SyncController::class, 'store'])->name('sync.store');
        Route::get('sync', [SyncController::class, 'logs'])->name('sync.logs');
    });
});
