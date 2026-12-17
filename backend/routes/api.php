<?php

use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\ThemeController;
use App\Http\Controllers\Api\VideoController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function (): void {
    Route::get('/videos', [VideoController::class, 'index']);
    Route::get('/videos/{video}', [VideoController::class, 'show']);
    Route::post('/videos/{video}/views', [VideoController::class, 'incrementViews'])
        ->middleware('throttle:views');

    Route::get('/themes', [ThemeController::class, 'index']);
    Route::get('/themes/{theme}', [ThemeController::class, 'show']);

    Route::get('/stats', [StatsController::class, 'index']);
});
