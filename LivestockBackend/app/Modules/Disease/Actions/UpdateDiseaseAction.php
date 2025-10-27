<?php


namespace App\Modules\Disease\Actions;

use App\Helpers\Helper;
use App\Modules\Disease\DTO\StoreDiseaseDTO;
use App\Modules\Disease\DTO\UpdateDiseaseDTO;
use App\Modules\Disease\Models\Disease;
use Illuminate\Support\Facades\Auth;

class UpdateDiseaseAction
{
    public static function execute(Disease $Disease, UpdateDiseaseDTO $updateDiseaseDTO)
    {
        $Disease->update($updateDiseaseDTO->toArray());
        return Helper::createSuccessResponse(['Disease' => $Disease], 'Updated Successfully');
    }

}
