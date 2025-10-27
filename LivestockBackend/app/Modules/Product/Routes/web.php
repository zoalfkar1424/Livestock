<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Products"], function () {
    Route::get('index/search', [\App\Modules\Product\Controllers\ProductDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Products/datatable', [\App\Modules\Product\Controllers\ProductDashboardController::class, 'indexDT']);
    Route::resource('Products', \App\Modules\Product\Controllers\ProductDashboardController::class);
});
