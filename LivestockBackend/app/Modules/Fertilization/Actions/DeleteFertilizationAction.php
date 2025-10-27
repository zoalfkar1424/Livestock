<?php


namespace App\Modules\Fertilization\Actions;

use App\Helpers\Helper;
use App\Modules\Fertilization\Models\Fertilization;

class DeleteFertilizationAction
{
    public static function execute(Fertilization $Fertilization)
    {
        $Fertilization->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
