<?php

namespace App\Modules\DiseaseCategory\ViewModels;

use App\Modules\DiseaseCategory\Models\DiseaseCategory;

class DiseaseCategoryShowVM
{

    public static function toArray(DiseaseCategory $DiseaseCategory)
    {
        return ['DiseaseCategory' => self::handle($DiseaseCategory)];
    }

    public static function handle($DiseaseCategory)
    {
        return $DiseaseCategory;
    }

    public static function toAttr(DiseaseCategory $DiseaseCategory)
    {
        return self::handle($DiseaseCategory);
    }
}
