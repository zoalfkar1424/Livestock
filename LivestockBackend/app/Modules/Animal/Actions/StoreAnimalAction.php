<?php


namespace App\Modules\Animal\Actions;

use App\Helpers\Helper;
use App\Modules\Animal\DTO\StoreAnimalDTO;
use App\Modules\Animal\Models\Animal;

class StoreAnimalAction
{

    public static function execute(StoreAnimalDTO $AnimalDTO)
    {
        $Animal = new Animal($AnimalDTO->toArray());
        $Animal->save();
        return Helper::createSuccessResponse(['Animal' => $Animal], 'Added Successfully');
    }
}
