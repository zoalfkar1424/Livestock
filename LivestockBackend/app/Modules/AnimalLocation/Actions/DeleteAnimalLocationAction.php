<?php


namespace App\Modules\AnimalLocation\Actions;

use App\Helpers\Helper;
use App\Modules\AnimalLocation\Models\AnimalLocation;

class DeleteAnimalLocationAction
{
    public static function execute(AnimalLocation $AnimalLocation)
    {
        $AnimalLocation->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
