<?php


namespace App\Modules\Governorate\Actions;

use App\Helpers\Helper;
use App\Modules\Governorate\DTO\StoreGovernorateDTO;
use App\Modules\Governorate\DTO\UpdateGovernorateDTO;
use App\Modules\Governorate\Models\Governorate;
use Illuminate\Support\Facades\Auth;

class UpdateGovernorateAction
{
    public static function execute(Governorate $Governorate, UpdateGovernorateDTO $updateGovernorateDTO)
    {
        $Governorate->update($updateGovernorateDTO->toArray());
        return Helper::createSuccessResponse(['Governorate' => $Governorate], 'Updated Successfully');
    }

}
