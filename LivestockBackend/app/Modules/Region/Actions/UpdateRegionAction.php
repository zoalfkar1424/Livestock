<?php


namespace App\Modules\Region\Actions;

use App\Helpers\Helper;
use App\Modules\Region\DTO\StoreRegionDTO;
use App\Modules\Region\DTO\UpdateRegionDTO;
use App\Modules\Region\Models\Region;
use Illuminate\Support\Facades\Auth;

class UpdateRegionAction
{
    public static function execute(Region $Region, UpdateRegionDTO $updateRegionDTO)
    {
        $Region->update($updateRegionDTO->toArray());
        return Helper::createSuccessResponse(['Region' => $Region], 'Updated Successfully');
    }

}
