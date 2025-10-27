<?php


namespace App\Modules\Vaccination\Actions;

use App\Helpers\Helper;
use App\Modules\Vaccination\DTO\StoreVaccinationDTO;
use App\Modules\Vaccination\DTO\UpdateVaccinationDTO;
use App\Modules\Vaccination\Models\Vaccination;
use Illuminate\Support\Facades\Auth;

class UpdateVaccinationAction
{
    public static function execute(Vaccination $Vaccination, UpdateVaccinationDTO $updateVaccinationDTO)
    {
        $Vaccination->update($updateVaccinationDTO->toArray());
        return Helper::createSuccessResponse(['Vaccination' => $Vaccination], 'Updated Successfully');
    }

}
