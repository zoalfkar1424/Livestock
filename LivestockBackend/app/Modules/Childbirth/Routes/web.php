<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Childbirths"], function () {
    Route::get('index/search', [\App\Modules\Childbirth\Controllers\ChildbirthDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Childbirths/datatable', [\App\Modules\Childbirth\Controllers\ChildbirthDashboardController::class, 'indexDT']);
    Route::resource('Childbirths', \App\Modules\Childbirth\Controllers\ChildbirthDashboardController::class);
});
