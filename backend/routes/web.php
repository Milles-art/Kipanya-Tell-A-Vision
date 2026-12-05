<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlaylistController;
use App\Http\Controllers\Admin\SyncController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.submit');
    });

    Route::middleware('admin')->group(function (): void {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('playlists', [PlaylistController::class, 'index'])->name('playlists.index');
        Route::put('playlists/{playlist}', [PlaylistController::class, 'update'])->name('playlists.update');

        Route::get('themes', [ThemeController::class, 'index'])->name('themes.index');
        Route::put('themes/{theme}', [ThemeController::class, 'update'])->name('themes.update');

        Route::get('videos', [VideoController::class, 'index'])->name('videos.index');
        Route::put('videos/{video}', [VideoController::class, 'update'])->name('videos.update');
        Route::delete('videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');

        Route::get('sync-log', [SyncController::class, 'log'])->name('sync-log.index');
        Route::post('sync', [SyncController::class, 'store'])->name('sync.store');
        Route::post('playlists/{playlist}/sync', [SyncController::class, 'playlist'])->name('playlists.sync');
    });
});
