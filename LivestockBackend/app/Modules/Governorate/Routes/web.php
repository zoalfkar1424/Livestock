<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Governorates"], function () {
    Route::get('index/search', [\App\Modules\Governorate\Controllers\GovernorateDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Governorates/datatable', [\App\Modules\Governorate\Controllers\GovernorateDashboardController::class, 'indexDT']);
    Route::resource('Governorates', \App\Modules\Governorate\Controllers\GovernorateDashboardController::class);
});
