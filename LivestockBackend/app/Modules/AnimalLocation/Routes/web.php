<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "AnimalLocations"], function () {
    Route::get('index/search', [\App\Modules\AnimalLocation\Controllers\AnimalLocationDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('AnimalLocations/datatable', [\App\Modules\AnimalLocation\Controllers\AnimalLocationDashboardController::class, 'indexDT']);
    Route::resource('AnimalLocations', \App\Modules\AnimalLocation\Controllers\AnimalLocationDashboardController::class);
});
