<?php

namespace App\Modules\IUnit\ViewModels;

use App\Modules\IUnit\Models\IUnit;

class IUnitShowVM
{

    public static function toArray(IUnit $IUnit)
    {
        return ['IUnit' => self::handle($IUnit)];
    }

    public static function handle($IUnit)
    {
        return $IUnit;
    }

    public static function toAttr(IUnit $IUnit)
    {
        return self::handle($IUnit);
    }
}
