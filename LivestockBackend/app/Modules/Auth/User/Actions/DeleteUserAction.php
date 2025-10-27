<?php


namespace App\Modules\Auth\User\Actions;


use App\Modules\Auth\User\Models\User;

class DeleteUserAction
{
  public static function execute(User $User)
  {
    $User->delete();
  }

}
