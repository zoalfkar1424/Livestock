<?php


namespace App\Modules\Breed\Actions;

use App\Helpers\Helper;
use App\Modules\Breed\DTO\StoreBreedDTO;
use App\Modules\Breed\Models\Breed;

class StoreBreedAction
{

    public static function execute(StoreBreedDTO $BreedDTO)
    {
        $Breed = new Breed($BreedDTO->toArray());
        $Breed->save();
        return Helper::createSuccessResponse(['Breed' => $Breed], 'Added Successfully');
    }
}
