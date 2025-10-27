<?php


namespace App\Modules\IVaccination\Actions;

use App\Helpers\Helper;
use App\Modules\IVaccination\DTO\StoreIVaccinationDTO;
use App\Modules\IVaccination\Models\IVaccination;

class StoreIVaccinationAction
{

    public static function execute(StoreIVaccinationDTO $IVaccinationDTO)
    {
        $IVaccination = new IVaccination($IVaccinationDTO->toArray());
        $IVaccination->save();
        return Helper::createSuccessResponse(['IVaccination' => $IVaccination], 'Added Successfully');
    }
}
