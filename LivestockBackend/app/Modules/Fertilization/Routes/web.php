<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Fertilizations"], function () {
    Route::get('index/search', [\App\Modules\Fertilization\Controllers\FertilizationDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Fertilizations/datatable', [\App\Modules\Fertilization\Controllers\FertilizationDashboardController::class, 'indexDT']);
    Route::resource('Fertilizations', \App\Modules\Fertilization\Controllers\FertilizationDashboardController::class);
});
