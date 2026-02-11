<?php

use App\Http\Controllers\Api\FetchAdController;
use App\Http\Controllers\Api\LogLeadController;
use App\Http\Controllers\Api\SnippetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group (no CSRF, stateless).
|
*/

Route::prefix('v1')->group(function () {
    Route::get('/fetch-ad', FetchAdController::class)
        ->middleware('throttle:60,1')
        ->name('api.fetch-ad');

    Route::post('/log-lead', LogLeadController::class)
        ->middleware('throttle:60,1')
        ->name('api.log-lead');

    Route::get('/snippet', SnippetController::class)
        ->middleware('throttle:30,1')
        ->name('api.snippet');
});
