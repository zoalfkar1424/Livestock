<?php


namespace App\Modules\DiseaseCategory\Actions;

use App\Helpers\Helper;
use App\Modules\DiseaseCategory\Models\DiseaseCategory;

class DeleteDiseaseCategoryAction
{
    public static function execute(DiseaseCategory $DiseaseCategory)
    {
        $DiseaseCategory->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
