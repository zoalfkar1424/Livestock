<?php


namespace App\Modules\Fertilization\Actions;

use App\Helpers\Helper;
use App\Modules\Fertilization\DTO\StoreFertilizationDTO;
use App\Modules\Fertilization\Models\Fertilization;

class StoreFertilizationAction
{

    public static function execute(StoreFertilizationDTO $FertilizationDTO)
    {
        $Fertilization = new Fertilization($FertilizationDTO->toArray());
        $Fertilization->save();
        return Helper::createSuccessResponse(['Fertilization' => $Fertilization], 'Added Successfully');
    }
}
