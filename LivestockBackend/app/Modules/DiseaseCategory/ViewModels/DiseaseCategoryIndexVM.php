<?php

namespace App\Modules\DiseaseCategory\ViewModels;

use App\Modules\DiseaseCategory\Models\DiseaseCategory;

class DiseaseCategoryIndexVM
{

    public static function toArray()
    {
        return ['DiseaseCategorys' => self::handle()];
    }

    public static function handle()
    {
        $DiseaseCategorys = DiseaseCategory::all();
        $arr = [];
        foreach ($DiseaseCategorys as $DiseaseCategory) {
            $DiseaseCategoryVM = new DiseaseCategoryShowVM();
            array_push($arr, $DiseaseCategoryVM->toAttr($DiseaseCategory));
        }
        return $arr;
    }
}
