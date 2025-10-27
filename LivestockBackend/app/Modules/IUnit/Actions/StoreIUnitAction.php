<?php


namespace App\Modules\IUnit\Actions;

use App\Helpers\Helper;
use App\Modules\IUnit\DTO\StoreIUnitDTO;
use App\Modules\IUnit\Models\IUnit;

class StoreIUnitAction
{

    public static function execute(StoreIUnitDTO $IUnitDTO)
    {
        $IUnit = new IUnit($IUnitDTO->toArray());
        $IUnit->save();
        return Helper::createSuccessResponse(['IUnit' => $IUnit], 'Added Successfully');
    }
}
