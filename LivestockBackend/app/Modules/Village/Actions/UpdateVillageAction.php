<?php


namespace App\Modules\Village\Actions;

use App\Helpers\Helper;
use App\Modules\Village\DTO\StoreVillageDTO;
use App\Modules\Village\DTO\UpdateVillageDTO;
use App\Modules\Village\Models\Village;
use Illuminate\Support\Facades\Auth;

class UpdateVillageAction
{
    public static function execute(Village $Village, UpdateVillageDTO $updateVillageDTO)
    {
        $Village->update($updateVillageDTO->toArray());
        return Helper::createSuccessResponse(['Village' => $Village], 'Updated Successfully');
    }

}
