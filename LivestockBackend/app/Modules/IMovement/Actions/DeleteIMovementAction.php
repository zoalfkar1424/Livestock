<?php


namespace App\Modules\IMovement\Actions;

use App\Helpers\Helper;
use App\Modules\IMovement\Models\IMovement;

class DeleteIMovementAction
{
    public static function execute(IMovement $IMovement)
    {
        $IMovement->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
