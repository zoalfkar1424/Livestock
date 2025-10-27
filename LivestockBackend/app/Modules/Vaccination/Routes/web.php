<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "Vaccinations"], function () {
    Route::get('index/search', [\App\Modules\Vaccination\Controllers\VaccinationDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('Vaccinations/datatable', [\App\Modules\Vaccination\Controllers\VaccinationDashboardController::class, 'indexDT']);
    Route::resource('Vaccinations', \App\Modules\Vaccination\Controllers\VaccinationDashboardController::class);
});
