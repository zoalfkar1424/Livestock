<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Movements"], function () {
    Route::get('index/search', [\App\Modules\Movement\Controllers\MovementDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Movements/datatable', [\App\Modules\Movement\Controllers\MovementDashboardController::class, 'indexDT']);
    Route::resource('Movements', \App\Modules\Movement\Controllers\MovementDashboardController::class);
});
