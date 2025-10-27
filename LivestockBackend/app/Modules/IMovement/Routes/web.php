<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "IMovements"], function () {
    Route::get('index/search', [\App\Modules\IMovement\Controllers\IMovementDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('IMovements/datatable', [\App\Modules\IMovement\Controllers\IMovementDashboardController::class, 'indexDT']);
    Route::resource('IMovements', \App\Modules\IMovement\Controllers\IMovementDashboardController::class);
});
