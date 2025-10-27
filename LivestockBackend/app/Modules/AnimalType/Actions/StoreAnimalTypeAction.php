<?php


namespace App\Modules\AnimalType\Actions;

use App\Helpers\Helper;
use App\Modules\AnimalType\DTO\StoreAnimalTypeDTO;
use App\Modules\AnimalType\Models\AnimalType;

class StoreAnimalTypeAction
{

    public static function execute(StoreAnimalTypeDTO $AnimalTypeDTO)
    {
        $AnimalType = new AnimalType($AnimalTypeDTO->toArray());
        $AnimalType->save();
        return Helper::createSuccessResponse(['AnimalType' => $AnimalType], 'Added Successfully');
    }
}
