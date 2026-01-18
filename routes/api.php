<?php

use App\Http\Controllers\Api\Property\ListPropertiesController;
use App\Http\Controllers\Api\Property\ShowPropertyController;
use Illuminate\Support\Facades\Route;

Route::prefix('properties')->name('properties.')->middleware(['throttle:api'])->group(function () {
    Route::get('/', ListPropertiesController::class)->name('index');
    Route::get('/{property}', ShowPropertyController::class)->name('show');
});
