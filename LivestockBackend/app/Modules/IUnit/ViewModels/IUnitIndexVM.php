<?php

namespace App\Modules\IUnit\ViewModels;

use App\Modules\IUnit\Models\IUnit;

class IUnitIndexVM
{

    public static function toArray()
    {
        return ['IUnits' => self::handle()];
    }

    public static function handle()
    {
        $IUnits = IUnit::all();
        $arr = [];
        foreach ($IUnits as $IUnit) {
            $IUnitVM = new IUnitShowVM();
            array_push($arr, $IUnitVM->toAttr($IUnit));
        }
        return $arr;
    }
}
