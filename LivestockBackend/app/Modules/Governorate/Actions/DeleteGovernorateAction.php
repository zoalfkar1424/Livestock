<?php


namespace App\Modules\Governorate\Actions;

use App\Helpers\Helper;
use App\Modules\Governorate\Models\Governorate;

class DeleteGovernorateAction
{
    public static function execute(Governorate $Governorate)
    {
        $Governorate->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
