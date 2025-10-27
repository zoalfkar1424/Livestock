<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Modules\Auth\User\Models\User;
use \Illuminate\Support\Facades\Hash;
use \Carbon\Carbon;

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

Route::post('login', function (Request $request) {
    $User = User::with(['governorate'])->Where('phone', $request->phone)->first();
    if ($User && Hash::check($request->password, $User->password)) {
        $objToken = $User->createToken('MyApp', ['mobile']);
        $strToken = $objToken->accessToken;
        $expiration = $objToken->token->expires_at->diffInSeconds(Carbon::now());
        $User->login_times = $User->login_times + 1;
        $increment = (int)explode('-', $User->revision_key)[0];
        $increment = $increment + 1;
        $User->revision_key = \App\Helpers\Helper::generateKey($increment);
        $User->update();
        $User->login_times = $User->login_times - 1;

        $initData = \App\Modules\Auth\User\Actions\InitDataAction::execute($User);

        return response()->json([
            "token_type" => "Bearer",
            "expires_in" => $expiration,
            "access_token" => $strToken,
            'info' => $User,
            'initData' => [
                ...$initData
            ]
        ], 200);
    } else {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
});

Route::post('user/info', function () {
    $User = \Illuminate\Support\Facades\Auth::guard('api')->user();
    if ($User) {
        $User = User::where('id', $User->id)->first();
        $User->login_times = $User->login_times + 1;
        $User->update();
        return response()->json([
            'success' => true,
            'initData' => \App\Modules\Auth\User\Actions\InitDataAction::execute($User)
        ], 200);
    } else {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
});


Route::post('dashboard/login', function (Request $request) {
    $admin = \App\Modules\Auth\Admin\Models\Admin::Where('email', $request->email)->first();
    if ($admin && Hash::check($request->password, $admin->password)) {
//    foreach ($admin->tokens as $token) {
//      $token->revoke();
//    }
        if (count($admin->getPermissionsViaRoles()) > 0) {
            $objToken = $admin->createToken('Admin');
            $admin['abilities'] = $admin->getPermissionsViaRoles()->map(function ($item) {
                return [
                    "subject" => $item->name,
                    'action' => 'call'
                ];
            });
        } else {
            $objToken = $admin->createToken('MyApp', ['admin']);
            $admin['abilities'] = [];
        }
        if ($admin->id === 1) {
            $admin['abilities'] = [
                [
                    'subject' => 'all',
                    'action' => 'manage'
                ]
            ];
        }
        $admin['abilities'] = [
            [
                'subject' => 'all',
                'action' => 'manage'
            ]
        ];
        $strToken = $objToken->plainTextToken;
        return response()->json(
            [
                'message' => "Welcome $admin->name",
                'data' =>
                    [
                        "token_type" => "Bearer",
                        "token" => $strToken,
                        'user' => $admin
                    ]
            ], 200);
    } else {
        return response()->json(['error' => 'Unauthorized', 'message' => 'Unauthorized', 'data' => null], 401);
    }
});

Route::middleware('auth:sanctum')->post('login-token', function (Request $request) {
    $admin = $request->user();
    $admin = \App\Modules\Auth\Admin\Models\Admin::find($admin->id);
    if ($admin) {
        if (count($admin->getPermissionsViaRoles()) > 0) {
            $admin->setAttribute('role_name', $admin->role->name);
            $objToken = $admin->createToken('Admin');
            $admin['abilities'] = $admin->getPermissionsViaRoles()->map(function ($item) {
                return [
                    "subject" => $item->name,
                    'action' => 'call'
                ];
            });
        } else {
            $objToken = $admin->createToken('MyApp', ['admin']);
            $admin['abilities'] = [];
        }
        if ($admin->id === 1) {
            $admin['abilities'] = [
                [
                    'subject' => 'all',
                    'action' => 'manage'
                ]
            ];
        }

        $admin['abilities'] = [
            [
                'subject' => 'all',
                'action' => 'manage'
            ]
        ];
        $strToken = $objToken->plainTextToken;
        return response()->json(
            [
                'message' => "Welcome back $admin->name",
                'data' =>
                    [
                        "token_type" => "Bearer",
                        "token" => $strToken,
                        'user' => $admin
                    ]
            ], 200);
    } else {
        return response()->json(['error' => 'Unauthorized', 'message' => 'Unauthorized', 'data' => null], 401);
    }
});
