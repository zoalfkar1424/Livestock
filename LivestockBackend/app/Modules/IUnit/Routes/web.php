<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "IUnits"], function () {
    Route::get('index/search', [\App\Modules\IUnit\Controllers\IUnitDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('IUnits/datatable', [\App\Modules\IUnit\Controllers\IUnitDashboardController::class, 'indexDT']);
    Route::resource('IUnits', \App\Modules\IUnit\Controllers\IUnitDashboardController::class);
});
