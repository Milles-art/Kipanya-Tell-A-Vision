<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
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

        Route::get('/', [ContentController::class, 'index'])->name('dashboard');
        Route::post('sync', [ContentController::class, 'sync'])->name('sync');
        Route::put('playlists', [ContentController::class, 'updatePlaylists'])->name('playlists.update');
        Route::put('videos/{video}', [ContentController::class, 'updateVideo'])->name('videos.update');
        Route::delete('videos/{video}', [ContentController::class, 'destroyVideo'])->name('videos.destroy');
    });
});
