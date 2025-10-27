<?php

namespace App\Modules\Region\ViewModels;

use App\Modules\Region\Models\Region;

class RegionIndexVM
{

    public static function toArray()
    {
        return ['Regions' => self::handle()];
    }

    public static function handle()
    {
        $Regions = Region::all();
        $arr = [];
        foreach ($Regions as $Region) {
            $RegionVM = new RegionShowVM();
            array_push($arr, $RegionVM->toAttr($Region));
        }
        return $arr;
    }
}
