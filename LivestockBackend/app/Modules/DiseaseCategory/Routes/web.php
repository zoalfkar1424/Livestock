<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "DiseaseCategorys"], function () {
    Route::get('index/search', [\App\Modules\DiseaseCategory\Controllers\DiseaseCategoryDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('DiseaseCategorys/datatable', [\App\Modules\DiseaseCategory\Controllers\DiseaseCategoryDashboardController::class, 'indexDT']);
    Route::resource('DiseaseCategorys', \App\Modules\DiseaseCategory\Controllers\DiseaseCategoryDashboardController::class);
});
