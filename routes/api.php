<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (v1)
|--------------------------------------------------------------------------
|
| Versioned REST API. Route definitions live in routes/api/v1.php so new
| versions can be added side by side without touching existing consumers.
|
*/

Route::prefix('v1')
    ->name('api.v1.')
    ->middleware('throttle:api')
    ->group(base_path('routes/api/v1.php'));
