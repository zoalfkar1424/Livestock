<?php


namespace App\Modules\Disease\Actions;

use App\Helpers\Helper;
use App\Modules\Disease\DTO\StoreDiseaseDTO;
use App\Modules\Disease\Models\Disease;

class StoreDiseaseAction
{

    public static function execute(StoreDiseaseDTO $DiseaseDTO)
    {
        $Disease = new Disease($DiseaseDTO->toArray());
        $Disease->save();
        return Helper::createSuccessResponse(['Disease' => $Disease], 'Added Successfully');
    }
}
