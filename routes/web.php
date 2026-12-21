<?php

use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FacilityController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FacilityController::class, 'index'])->name('home');
Route::get('/facilities/{facility}', [FacilityController::class, 'show'])->name('facilities.show');
Route::view('/api-docs', 'api-docs')->name('api.docs');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1');
    Route::post('/login/demo', [AuthController::class, 'demo'])->name('login.demo')->middleware('throttle:20,1');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('facilities', AdminFacilityController::class)->except('show');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
