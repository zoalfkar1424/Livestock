<?php


namespace App\Modules\DiseaseCategory\Actions;

use App\Helpers\Helper;
use App\Modules\DiseaseCategory\DTO\StoreDiseaseCategoryDTO;
use App\Modules\DiseaseCategory\Models\DiseaseCategory;

class StoreDiseaseCategoryAction
{

    public static function execute(StoreDiseaseCategoryDTO $DiseaseCategoryDTO)
    {
        $DiseaseCategory = new DiseaseCategory($DiseaseCategoryDTO->toArray());
        $DiseaseCategory->save();
        return Helper::createSuccessResponse(['DiseaseCategory' => $DiseaseCategory], 'Added Successfully');
    }
}
