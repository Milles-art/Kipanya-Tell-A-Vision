<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SyncController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'app' => 'Kipanya Content backend',
    'status' => 'ok',
    'docs' => '/up',
]));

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
