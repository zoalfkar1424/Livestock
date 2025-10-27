<?php


namespace App\Modules\Region\Actions;

use App\Helpers\Helper;
use App\Modules\Region\DTO\StoreRegionDTO;
use App\Modules\Region\Models\Region;

class StoreRegionAction
{

    public static function execute(StoreRegionDTO $RegionDTO)
    {
        $Region = new Region($RegionDTO->toArray());
        $Region->save();
        return Helper::createSuccessResponse(['Region' => $Region], 'Added Successfully');
    }
}
