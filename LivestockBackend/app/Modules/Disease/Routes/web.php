<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Diseases"], function () {
    Route::get('index/search', [\App\Modules\Disease\Controllers\DiseaseDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Diseases/datatable', [\App\Modules\Disease\Controllers\DiseaseDashboardController::class, 'indexDT']);
    Route::resource('Diseases', \App\Modules\Disease\Controllers\DiseaseDashboardController::class);
});
