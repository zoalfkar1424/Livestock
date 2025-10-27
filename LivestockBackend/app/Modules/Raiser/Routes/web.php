<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Raisers"], function () {
    Route::get('index/search', [\App\Modules\Raiser\Controllers\RaiserDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Raisers/datatable', [\App\Modules\Raiser\Controllers\RaiserDashboardController::class, 'indexDT']);
    Route::resource('Raisers', \App\Modules\Raiser\Controllers\RaiserDashboardController::class);
});
