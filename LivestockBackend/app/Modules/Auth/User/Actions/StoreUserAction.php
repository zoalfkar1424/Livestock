<?php


namespace App\Modules\Auth\User\Actions;

use App\Helpers\Helper;
use App\Modules\Auth\User\DTO\UserDTO;
use App\Modules\Auth\User\Models\User;

class StoreUserAction
{

    public static function execute(UserDTO $UserDTO)
    {
        $User = new User($UserDTO->toArray());
//        $User->created_by_id = auth()->id();
        $User->save();
        return Helper::createSuccessResponse($User, 'Added successfully');
        return $response;
    }
}
