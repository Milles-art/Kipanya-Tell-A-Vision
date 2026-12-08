<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'app' => 'Kipanya Content backend',
    'status' => 'ok',
    'docs' => '/up',
]));
