<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Regions"], function () {
    Route::get('index/search', [\App\Modules\Region\Controllers\RegionDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Regions/datatable', [\App\Modules\Region\Controllers\RegionDashboardController::class, 'indexDT']);
    Route::resource('Regions', \App\Modules\Region\Controllers\RegionDashboardController::class);
});
