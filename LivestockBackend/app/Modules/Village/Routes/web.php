<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Villages"], function () {
    Route::get('index/search', [\App\Modules\Village\Controllers\VillageDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Villages/datatable', [\App\Modules\Village\Controllers\VillageDashboardController::class, 'indexDT']);
    Route::resource('Villages', \App\Modules\Village\Controllers\VillageDashboardController::class);
});
