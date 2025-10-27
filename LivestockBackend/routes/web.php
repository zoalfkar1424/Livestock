<?php

use App\Helpers\Files;
use App\Modules\Fertilization\Models\Fertilization;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Barryvdh\Debugbar\Facades\Debugbar;

Route::get('/', function () {
    $ss = \Illuminate\Support\Facades\DB::connection('sqlsrv')->table('lms_Fertilization')->get();
    foreach ($ss as $s) {
        \Illuminate\Support\Facades\DB::connection('sqlsrv')->table('lms_Fertilization')->where('Id', $s->Id)->update(['Code' => \Illuminate\Support\Str::random(20)]);
    }
    // 4 message types
    Debugbar::info('INFO');
    Debugbar::error('ERROR');
    Debugbar::warning('WARNING');
    Debugbar::addMessage('NEW MESSAGE');
    return view('welcome');
});

Route::get('setting/all', function () {
    return response()->json(
        [
            'message' => '',
            'data' => [
                'app' => [
                    'langs' => [
                        'ar',
                        'en'
                    ],
                    "date_format" => "Y-m-d"
                ]
            ]
        ]
        , 200);
});

Route::post('support/store', function (Request $request) {
    return response()->json(['message' => 'Success'], 200);
});

Route::get('send/notification', function (Request $request) {
    $ss = new \App\Modules\Auth\Notification\DTO\NotificationDTO(['title' => 'aa', 'body' => ['a' => 'asd'], 'responsibles' => ['fwe2hlq0dU3NndL_MLXP3Z:APA91bG66ImHTTIwPjqrhTxdFn8EzqdJAxfTVz3fI_6lZhBuSJhzOqCtx3ptZq0LEACWWX9uvw9Kd1ozsLAWRA6xlCUdYobLJSRMoweHK1-jX2sk22VB7JyF-jWkxdi_q9sNFCglGE1A']]);
    return \App\Modules\Auth\Notification\Actions\StoreNotificationAction::execute($ss);
});

Route::group(['middleware' => 'auth:sanctum'], function () {

    Route::post('send/notification', [\App\Modules\Auth\Notification\Controllers\NotificationDashboardController::class, 'sendWebNotification'])->name('send.notification');

    Route::post('file/upload', function (\Illuminate\Http\Request $request) {
        return \App\Helpers\Helper::createSuccessResponse(['file' => Files::defaultUploadWithOriginalName($request['file'])], 'File uploaded successfully');
    })->name('file.upload');

//  Admins
    Route::resource('admins', \App\Modules\Auth\Admin\Controllers\AdminDashboardController::class);
    Route::get('admin/getAllAdminsWithQ', [\App\Modules\Auth\Admin\Controllers\AdminDashboardController::class, 'getAllAdminsWithQ']);

//  Users
    Route::resource('Users', \App\Modules\Auth\User\Controllers\UserDashboardController::class);
    Route::delete('User/activateTeamMember/{User}', [\App\Modules\Auth\User\Controllers\UserDashboardController::class, 'activateTeamMember']);
    Route::delete('User/deActivateTeamMember/{User}', [\App\Modules\Auth\User\Controllers\UserDashboardController::class, 'deActivateTeamMember']);
    Route::get('delegates/getAllDelegatesWithQ', [\App\Modules\Auth\User\Controllers\UserDashboardController::class, 'getAllDelegatesWithQ'])->name('delegates.getList');
    Route::get('User/getAllUsersWithQ', [\App\Modules\Auth\User\Controllers\UserDashboardController::class, 'getAllUsersWithQ'])->name('Users.getList');
    Route::get('projectmanagers/getAllProjectManagersWithQ', [\App\Modules\Auth\User\Controllers\UserDashboardController::class, 'getAllProjectManagersWithQ'])->name('projectnmanagers.getList');
    Route::get('projectmanagers/getAllProjectManagersForProjectWithQ/{project}', [\App\Modules\Auth\User\Controllers\UserDashboardController::class, 'getAllProjectManagersForProjectWithQ'])->name('.project.projectnmanagers.getList');

//  Notifications
    Route::resource('notifications', \App\Modules\Auth\Notification\Controllers\NotificationDashboardController::class);
    Route::get('notify', [\App\Modules\Auth\Notification\Controllers\NotificationDashboardController::class, 'notifiedIndex'])->name('notify.Users');

});
