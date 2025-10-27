<?php


namespace App\Modules\Childbirth_Newborn\Actions;

use App\Helpers\Helper;
use App\Modules\Childbirth_Newborn\Models\Childbirth_Newborn;

class DeleteChildbirth_NewbornAction
{
    public static function execute(Childbirth_Newborn $Childbirth_Newborn)
    {
        $Childbirth_Newborn->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
