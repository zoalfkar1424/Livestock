<?php


namespace App\Modules\Breed\Actions;

use App\Helpers\Helper;
use App\Modules\Breed\DTO\StoreBreedDTO;
use App\Modules\Breed\DTO\UpdateBreedDTO;
use App\Modules\Breed\Models\Breed;
use Illuminate\Support\Facades\Auth;

class UpdateBreedAction
{
    public static function execute(Breed $Breed, UpdateBreedDTO $updateBreedDTO)
    {
        $Breed->update($updateBreedDTO->toArray());
        return Helper::createSuccessResponse(['Breed' => $Breed], 'Updated Successfully');
    }

}
