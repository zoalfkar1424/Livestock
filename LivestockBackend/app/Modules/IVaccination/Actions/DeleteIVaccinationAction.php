<?php


namespace App\Modules\IVaccination\Actions;

use App\Helpers\Helper;
use App\Modules\IVaccination\Models\IVaccination;

class DeleteIVaccinationAction
{
    public static function execute(IVaccination $IVaccination)
    {
        $IVaccination->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
