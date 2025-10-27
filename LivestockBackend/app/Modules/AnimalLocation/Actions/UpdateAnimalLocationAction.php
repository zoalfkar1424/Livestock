<?php


namespace App\Modules\AnimalLocation\Actions;

use App\Helpers\Helper;
use App\Modules\AnimalLocation\DTO\StoreAnimalLocationDTO;
use App\Modules\AnimalLocation\DTO\UpdateAnimalLocationDTO;
use App\Modules\AnimalLocation\Models\AnimalLocation;
use Illuminate\Support\Facades\Auth;

class UpdateAnimalLocationAction
{
    public static function execute(AnimalLocation $AnimalLocation, UpdateAnimalLocationDTO $updateAnimalLocationDTO)
    {
        $AnimalLocation->update($updateAnimalLocationDTO->toArray());
        return Helper::createSuccessResponse(['AnimalLocation' => $AnimalLocation], 'Updated Successfully');
    }

}
