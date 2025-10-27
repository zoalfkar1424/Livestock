<?php


namespace App\Modules\Disease\Actions;

use App\Helpers\Helper;
use App\Modules\Disease\Models\Disease;

class DeleteDiseaseAction
{
    public static function execute(Disease $Disease)
    {
        $Disease->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
