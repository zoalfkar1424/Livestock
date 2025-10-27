<?php

namespace App\Modules\Governorate\ViewModels;

use App\Modules\Governorate\Models\Governorate;

class GovernorateIndexVM
{

    public static function toArray()
    {
        return ['Governorates' => self::handle()];
    }

    public static function handle()
    {
        $Governorates = Governorate::all();
        $arr = [];
        foreach ($Governorates as $Governorate) {
            $GovernorateVM = new GovernorateShowVM();
            array_push($arr, $GovernorateVM->toAttr($Governorate));
        }
        return $arr;
    }
}
