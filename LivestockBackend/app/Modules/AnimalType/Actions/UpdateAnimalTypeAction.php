<?php


namespace App\Modules\AnimalType\Actions;

use App\Helpers\Helper;
use App\Modules\AnimalType\DTO\StoreAnimalTypeDTO;
use App\Modules\AnimalType\DTO\UpdateAnimalTypeDTO;
use App\Modules\AnimalType\Models\AnimalType;
use Illuminate\Support\Facades\Auth;

class UpdateAnimalTypeAction
{
    public static function execute(AnimalType $AnimalType, UpdateAnimalTypeDTO $updateAnimalTypeDTO)
    {
        $AnimalType->update($updateAnimalTypeDTO->toArray());
        return Helper::createSuccessResponse(['AnimalType' => $AnimalType], 'Updated Successfully');
    }

}
