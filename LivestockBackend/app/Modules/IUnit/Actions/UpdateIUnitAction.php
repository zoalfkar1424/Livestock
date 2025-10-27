<?php


namespace App\Modules\IUnit\Actions;

use App\Helpers\Helper;
use App\Modules\IUnit\DTO\StoreIUnitDTO;
use App\Modules\IUnit\DTO\UpdateIUnitDTO;
use App\Modules\IUnit\Models\IUnit;
use Illuminate\Support\Facades\Auth;

class UpdateIUnitAction
{
    public static function execute(IUnit $IUnit, UpdateIUnitDTO $updateIUnitDTO)
    {
        $IUnit->update($updateIUnitDTO->toArray());
        return Helper::createSuccessResponse(['IUnit' => $IUnit], 'Updated Successfully');
    }

}
