<?php


namespace App\Modules\DiseaseCategory\Actions;

use App\Helpers\Helper;
use App\Modules\DiseaseCategory\DTO\StoreDiseaseCategoryDTO;
use App\Modules\DiseaseCategory\DTO\UpdateDiseaseCategoryDTO;
use App\Modules\DiseaseCategory\Models\DiseaseCategory;
use Illuminate\Support\Facades\Auth;

class UpdateDiseaseCategoryAction
{
    public static function execute(DiseaseCategory $DiseaseCategory, UpdateDiseaseCategoryDTO $updateDiseaseCategoryDTO)
    {
        $DiseaseCategory->update($updateDiseaseCategoryDTO->toArray());
        return Helper::createSuccessResponse(['DiseaseCategory' => $DiseaseCategory], 'Updated Successfully');
    }

}
