<?php

use Illuminate\Support\Facades\Route;
use Modules\Episode\Http\Controllers\EpisodeController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('episodes', EpisodeController::class)->names('episode');
});
