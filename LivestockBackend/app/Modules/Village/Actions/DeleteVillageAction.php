<?php


namespace App\Modules\Village\Actions;

use App\Helpers\Helper;
use App\Modules\Village\Models\Village;

class DeleteVillageAction
{
    public static function execute(Village $Village)
    {
        $Village->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
