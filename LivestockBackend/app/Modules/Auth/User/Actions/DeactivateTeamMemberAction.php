<?php


namespace App\Modules\Auth\User\Actions;

use App\Modules\Auth\User\Models\User;
use Illuminate\Support\Facades\DB;

class DeactivateTeamMemberAction
{
    public static function execute(User $User)
    {
        $User->active = 0;
        $User->update();
    }

}
