<?php


namespace App\Modules\Fertilization\Actions;

use App\Helpers\Helper;
use App\Modules\Fertilization\DTO\StoreFertilizationDTO;
use App\Modules\Fertilization\DTO\UpdateFertilizationDTO;
use App\Modules\Fertilization\Models\Fertilization;
use Illuminate\Support\Facades\Auth;

class UpdateFertilizationAction
{
    public static function execute(Fertilization $Fertilization, UpdateFertilizationDTO $updateFertilizationDTO)
    {
        $Fertilization->update($updateFertilizationDTO->toArray());
        return Helper::createSuccessResponse(['Fertilization' => $Fertilization], 'Updated Successfully');
    }

}
