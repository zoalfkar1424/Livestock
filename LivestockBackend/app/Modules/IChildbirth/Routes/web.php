<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "IChildbirths"], function () {
    Route::get('index/search', [\App\Modules\IChildbirth\Controllers\IChildbirthDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('IChildbirths/datatable', [\App\Modules\IChildbirth\Controllers\IChildbirthDashboardController::class, 'indexDT']);
    Route::resource('IChildbirths', \App\Modules\IChildbirth\Controllers\IChildbirthDashboardController::class);
});
