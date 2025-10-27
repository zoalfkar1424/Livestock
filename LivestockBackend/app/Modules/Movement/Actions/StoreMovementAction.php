<?php


namespace App\Modules\Movement\Actions;

use App\Helpers\Helper;
use App\Modules\Movement\DTO\StoreMovementDTO;
use App\Modules\Movement\Models\Movement;

class StoreMovementAction
{

    public static function execute(StoreMovementDTO $MovementDTO)
    {
        $Movement = new Movement($MovementDTO->toArray());
        $Movement->save();
        return Helper::createSuccessResponse(['Movement' => $Movement], 'Added Successfully');
    }
}
