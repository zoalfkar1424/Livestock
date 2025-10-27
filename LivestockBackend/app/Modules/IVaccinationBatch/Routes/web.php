<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "IVaccinationBatchs"], function () {
    Route::get('index/search', [\App\Modules\IVaccinationBatch\Controllers\IVaccinationBatchDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('IVaccinationBatchs/datatable', [\App\Modules\IVaccinationBatch\Controllers\IVaccinationBatchDashboardController::class, 'indexDT']);
    Route::resource('IVaccinationBatchs', \App\Modules\IVaccinationBatch\Controllers\IVaccinationBatchDashboardController::class);
});
