<?php

namespace App\Modules\IDisease\ViewModels;

use App\Modules\IDisease\Models\IDisease;

class IDiseaseIndexVM
{

    public static function toArray()
    {
        return ['IDiseases' => self::handle()];
    }

    public static function handle()
    {
        $IDiseases = IDisease::all();
        $arr = [];
        foreach ($IDiseases as $IDisease) {
            $IDiseaseVM = new IDiseaseShowVM();
            array_push($arr, $IDiseaseVM->toAttr($IDisease));
        }
        return $arr;
    }
}
