<?php

namespace App\Modules\Governorate\ViewModels;

use App\Modules\Governorate\Models\Governorate;

class GovernorateShowVM
{

    public static function toArray(Governorate $Governorate)
    {
        return ['Governorate' => self::handle($Governorate)];
    }

    public static function handle($Governorate)
    {
        return $Governorate;
    }

    public static function toAttr(Governorate $Governorate)
    {
        return self::handle($Governorate);
    }
}
