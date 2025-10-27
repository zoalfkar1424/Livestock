<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "IVaccinations"], function () {
    Route::get('index/search', [\App\Modules\IVaccination\Controllers\IVaccinationDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('IVaccinations/datatable', [\App\Modules\IVaccination\Controllers\IVaccinationDashboardController::class, 'indexDT']);
    Route::resource('IVaccinations', \App\Modules\IVaccination\Controllers\IVaccinationDashboardController::class);
});
