<?php


namespace App\Modules\Governorate\Actions;

use App\Helpers\Helper;
use App\Modules\Governorate\DTO\StoreGovernorateDTO;
use App\Modules\Governorate\Models\Governorate;

class StoreGovernorateAction
{

    public static function execute(StoreGovernorateDTO $GovernorateDTO)
    {
        $Governorate = new Governorate($GovernorateDTO->toArray());
        $Governorate->save();
        return Helper::createSuccessResponse(['Governorate' => $Governorate], 'Added Successfully');
    }
}
