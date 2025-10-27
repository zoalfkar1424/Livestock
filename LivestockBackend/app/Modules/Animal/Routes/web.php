<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Animals"], function () {
    Route::get('index/search', [\App\Modules\Animal\Controllers\AnimalDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Animals/datatable', [\App\Modules\Animal\Controllers\AnimalDashboardController::class, 'indexDT']);
    Route::resource('Animals', \App\Modules\Animal\Controllers\AnimalDashboardController::class);
});
