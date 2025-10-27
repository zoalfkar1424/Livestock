<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:sanctum', "prefix" => "TemplateModules"], function () {
    Route::get('index/search', [\App\Modules\TemplateModule\Controllers\TemplateModuleDashboardController::class, 'searchSelectOptions']);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('TemplateModules/datatable', [\App\Modules\TemplateModule\Controllers\TemplateModuleDashboardController::class, 'indexDT']);
    Route::resource('TemplateModules', \App\Modules\TemplateModule\Controllers\TemplateModuleDashboardController::class);
});
