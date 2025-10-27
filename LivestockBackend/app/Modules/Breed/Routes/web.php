<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Breeds"], function () {
    Route::get('index/search', [\App\Modules\Breed\Controllers\BreedDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Breeds/datatable', [\App\Modules\Breed\Controllers\BreedDashboardController::class, 'indexDT']);
    Route::resource('Breeds', \App\Modules\Breed\Controllers\BreedDashboardController::class);
});
