<?php


namespace App\Modules\Vaccination\Actions;

use App\Helpers\Helper;
use App\Modules\Vaccination\DTO\StoreVaccinationDTO;
use App\Modules\Vaccination\Models\Vaccination;

class StoreVaccinationAction
{

    public static function execute(StoreVaccinationDTO $VaccinationDTO)
    {
        $Vaccination = new Vaccination($VaccinationDTO->toArray());
        $Vaccination->save();
        return Helper::createSuccessResponse(['Vaccination' => $Vaccination], 'Added Successfully');
    }
}
