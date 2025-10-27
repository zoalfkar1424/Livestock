<?php


namespace App\Modules\Region\Actions;

use App\Helpers\Helper;
use App\Modules\Region\Models\Region;

class DeleteRegionAction
{
    public static function execute(Region $Region)
    {
        $Region->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
