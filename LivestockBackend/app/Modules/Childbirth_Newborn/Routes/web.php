<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Childbirth_Newborns"], function () {
    Route::get('index/search', [\App\Modules\Childbirth_Newborn\Controllers\Childbirth_NewbornDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Childbirth_Newborns/datatable', [\App\Modules\Childbirth_Newborn\Controllers\Childbirth_NewbornDashboardController::class, 'indexDT']);
    Route::resource('Childbirth_Newborns', \App\Modules\Childbirth_Newborn\Controllers\Childbirth_NewbornDashboardController::class);
});
