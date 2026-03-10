<?php

use App\Http\Controllers\Api\DataController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/data', [DataController::class, 'index']);
    Route::get('/comps', [DataController::class, 'comps']);
    Route::get('/comps/{comp}', [DataController::class, 'comp']);
    Route::get('/cards', [DataController::class, 'cards']);
    Route::get('/cards/{dbfId}', [DataController::class, 'card']);
});
