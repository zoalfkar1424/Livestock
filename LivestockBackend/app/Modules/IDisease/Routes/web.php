<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "IDiseases"], function () {
    Route::get('index/search', [\App\Modules\IDisease\Controllers\IDiseaseDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('IDiseases/datatable', [\App\Modules\IDisease\Controllers\IDiseaseDashboardController::class, 'indexDT']);
    Route::resource('IDiseases', \App\Modules\IDisease\Controllers\IDiseaseDashboardController::class);
});
