<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', static fn () => response()->json([
    'message' => 'HTTP API is available under /api',
]));
