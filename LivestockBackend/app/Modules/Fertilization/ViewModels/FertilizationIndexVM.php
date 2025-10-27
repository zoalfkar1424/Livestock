<?php

namespace App\Modules\Fertilization\ViewModels;

use App\Modules\Fertilization\Models\Fertilization;

class FertilizationIndexVM
{

    public static function toArray()
    {
        return ['Fertilizations' => self::handle()];
    }

    public static function handle()
    {
        $Fertilizations = Fertilization::all();
        $arr = [];
        foreach ($Fertilizations as $Fertilization) {
            $FertilizationVM = new FertilizationShowVM();
            array_push($arr, $FertilizationVM->toAttr($Fertilization));
        }
        return $arr;
    }
}
