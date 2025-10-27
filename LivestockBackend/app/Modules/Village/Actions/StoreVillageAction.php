<?php


namespace App\Modules\Village\Actions;

use App\Helpers\Helper;
use App\Modules\Village\DTO\StoreVillageDTO;
use App\Modules\Village\Models\Village;

class StoreVillageAction
{

    public static function execute(StoreVillageDTO $VillageDTO)
    {
        $Village = new Village($VillageDTO->toArray());
        $Village->save();
        return Helper::createSuccessResponse(['Village' => $Village], 'Added Successfully');
    }
}
