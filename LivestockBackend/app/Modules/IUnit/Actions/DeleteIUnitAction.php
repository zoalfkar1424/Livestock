<?php


namespace App\Modules\IUnit\Actions;

use App\Helpers\Helper;
use App\Modules\IUnit\Models\IUnit;

class DeleteIUnitAction
{
    public static function execute(IUnit $IUnit)
    {
        $IUnit->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
