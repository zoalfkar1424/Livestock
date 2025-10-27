<?php

namespace App\Modules\Village\ViewModels;

use App\Modules\Village\Models\Village;

class VillageIndexVM
{

    public static function toArray()
    {
        return ['Villages' => self::handle()];
    }

    public static function handle()
    {
        $Villages = Village::all();
        $arr = [];
        foreach ($Villages as $Village) {
            $VillageVM = new VillageShowVM();
            array_push($arr, $VillageVM->toAttr($Village));
        }
        return $arr;
    }
}
