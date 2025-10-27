<?php


namespace App\Modules\Vaccination\Actions;

use App\Helpers\Helper;
use App\Modules\Vaccination\Models\Vaccination;

class DeleteVaccinationAction
{
    public static function execute(Vaccination $Vaccination)
    {
        $Vaccination->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
