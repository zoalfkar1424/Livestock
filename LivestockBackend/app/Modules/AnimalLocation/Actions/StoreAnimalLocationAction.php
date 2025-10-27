<?php


namespace App\Modules\AnimalLocation\Actions;

use App\Helpers\Helper;
use App\Modules\AnimalLocation\DTO\StoreAnimalLocationDTO;
use App\Modules\AnimalLocation\Models\AnimalLocation;

class StoreAnimalLocationAction
{

    public static function execute(StoreAnimalLocationDTO $AnimalLocationDTO)
    {
        $AnimalLocation = new AnimalLocation($AnimalLocationDTO->toArray());
        $AnimalLocation->save();
        return Helper::createSuccessResponse(['AnimalLocation' => $AnimalLocation], 'Added Successfully');
    }
}
