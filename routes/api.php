<?php

use App\Http\Controllers\Api\FacilityController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/facilities', [FacilityController::class, 'index']);
    Route::get('/facilities/{facility}', [FacilityController::class, 'show']);
    Route::get('/departments', [FacilityController::class, 'departments']);
});
