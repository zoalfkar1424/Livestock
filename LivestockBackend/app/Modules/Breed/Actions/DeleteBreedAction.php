<?php


namespace App\Modules\Breed\Actions;

use App\Helpers\Helper;
use App\Modules\Breed\Models\Breed;

class DeleteBreedAction
{
    public static function execute(Breed $Breed)
    {
        $Breed->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
