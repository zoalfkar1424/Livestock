<?php


namespace App\Modules\Movement\Actions;

use App\Helpers\Helper;
use App\Modules\Movement\Models\Movement;

class DeleteMovementAction
{
    public static function execute(Movement $Movement)
    {
        $Movement->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
