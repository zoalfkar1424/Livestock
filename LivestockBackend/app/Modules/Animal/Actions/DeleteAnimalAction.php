<?php


namespace App\Modules\Animal\Actions;

use App\Helpers\Helper;
use App\Modules\Animal\Models\Animal;

class DeleteAnimalAction
{
    public static function execute(Animal $Animal)
    {
        $Animal->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
