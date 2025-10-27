<?php


namespace App\Modules\IVaccination\Actions;

use App\Helpers\Helper;
use App\Modules\IVaccination\DTO\StoreIVaccinationDTO;
use App\Modules\IVaccination\DTO\UpdateIVaccinationDTO;
use App\Modules\IVaccination\Models\IVaccination;
use Illuminate\Support\Facades\Auth;

class UpdateIVaccinationAction
{
    public static function execute(IVaccination $IVaccination, UpdateIVaccinationDTO $updateIVaccinationDTO)
    {
        $IVaccination->update($updateIVaccinationDTO->toArray());
        return Helper::createSuccessResponse(['IVaccination' => $IVaccination], 'Updated Successfully');
    }

}
