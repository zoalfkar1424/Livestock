<?php


namespace App\Modules\IDisease\Actions;

use App\Helpers\Helper;
use App\Modules\IDisease\Models\IDisease;

class DeleteIDiseaseAction
{
    public static function execute(IDisease $IDisease)
    {
        $IDisease->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
