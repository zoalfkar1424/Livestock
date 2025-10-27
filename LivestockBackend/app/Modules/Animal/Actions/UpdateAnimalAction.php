<?php


namespace App\Modules\Animal\Actions;

use App\Helpers\Helper;
use App\Modules\Animal\DTO\StoreAnimalDTO;
use App\Modules\Animal\DTO\UpdateAnimalDTO;
use App\Modules\Animal\Models\Animal;
use Illuminate\Support\Facades\Auth;

class UpdateAnimalAction
{
    public static function execute(Animal $Animal, UpdateAnimalDTO $updateAnimalDTO)
    {
        $Animal->update($updateAnimalDTO->toArray());
        return Helper::createSuccessResponse(['Animal' => $Animal], 'Updated Successfully');
    }

}
