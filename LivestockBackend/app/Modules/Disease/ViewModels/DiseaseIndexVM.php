<?php

namespace App\Modules\Disease\ViewModels;

use App\Modules\Disease\Models\Disease;

class DiseaseIndexVM
{

    public static function toArray()
    {
        return ['Diseases' => self::handle()];
    }

    public static function handle()
    {
        $Diseases = Disease::all();
        $arr = [];
        foreach ($Diseases as $Disease) {
            $DiseaseVM = new DiseaseShowVM();
            array_push($arr, $DiseaseVM->toAttr($Disease));
        }
        return $arr;
    }
}
