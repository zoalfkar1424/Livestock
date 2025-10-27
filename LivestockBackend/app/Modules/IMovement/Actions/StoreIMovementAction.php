<?php


namespace App\Modules\IMovement\Actions;

use App\Helpers\Helper;
use App\Modules\IMovement\DTO\StoreIMovementDTO;
use App\Modules\IMovement\Models\IMovement;

class StoreIMovementAction
{

    public static function execute(StoreIMovementDTO $IMovementDTO)
    {
        $IMovement = new IMovement($IMovementDTO->toArray());
        $IMovement->save();
        return Helper::createSuccessResponse(['IMovement' => $IMovement], 'Added Successfully');
    }
}
