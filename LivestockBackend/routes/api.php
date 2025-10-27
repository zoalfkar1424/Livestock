<?php

use App\Helpers\Helper;
use \Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('checkversion', function (Request $request) {
    switch ($request->os) {
        case 'android':
            return response()->json(['data' => ['version' => '0.0.1']], 200);
        case 'ios':
            return response()->json(['data' => ['version' => '0.0.1']], 200);
        default:
            return response()->json(['data' => ['version' => '']], 200);
    }
});

Route::group(['middleware' => ['auth:api'], 'as' => 'api.'], function () {
    Route::post('/sync-animals', function (Request $request) {
        $response = \App\Modules\Animal\Actions\SyncAnimalAction::execute($request);
        return Helper::response($response);
    });
});
