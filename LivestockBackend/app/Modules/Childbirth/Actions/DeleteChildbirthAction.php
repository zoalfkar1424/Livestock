<?php


namespace App\Modules\Childbirth\Actions;

use App\Helpers\Helper;
use App\Modules\Childbirth\Models\Childbirth;

class DeleteChildbirthAction
{
    public static function execute(Childbirth $Childbirth)
    {
        $Childbirth->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
