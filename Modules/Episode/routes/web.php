<?php

use Illuminate\Support\Facades\Route;
use Modules\Episode\Http\Controllers\EpisodeController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('episodes', EpisodeController::class)->names('episode');
});
