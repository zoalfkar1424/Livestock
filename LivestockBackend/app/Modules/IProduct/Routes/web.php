<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "IProducts"], function () {
    Route::get('index/search', [\App\Modules\IProduct\Controllers\IProductDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('IProducts/datatable', [\App\Modules\IProduct\Controllers\IProductDashboardController::class, 'indexDT']);
    Route::resource('IProducts', \App\Modules\IProduct\Controllers\IProductDashboardController::class);
});
