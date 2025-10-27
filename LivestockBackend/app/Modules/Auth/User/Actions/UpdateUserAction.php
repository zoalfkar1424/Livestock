<?php


namespace App\Modules\Auth\User\Actions;

use App\Modules\Auth\User\DTO\UserDTO;
use App\Modules\Auth\User\Models\User;
use Illuminate\Support\Facades\DB;

class UpdateUserAction
{
    public static function execute(User $User, UserDTO $UserDTO)
    {
        $User->update($UserDTO->toArray());
        return $User;
    }

}
