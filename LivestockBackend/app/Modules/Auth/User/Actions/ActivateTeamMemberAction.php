<?php


namespace App\Modules\Auth\User\Actions;

use App\Modules\Auth\User\Models\User;
use Illuminate\Support\Facades\DB;

class ActivateTeamMemberAction
{
    public static function execute(User $User)
    {
        $User->active = 1;
        $User->update();
    }

}
