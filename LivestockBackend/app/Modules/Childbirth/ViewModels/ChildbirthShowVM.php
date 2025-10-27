<?php

namespace App\Modules\Childbirth\ViewModels;

use App\Modules\Childbirth\Models\Childbirth;

class ChildbirthShowVM
{

    public static function toArray(Childbirth $Childbirth)
    {
        return ['Childbirth' => self::handle($Childbirth)];
    }

    public static function handle($Childbirth)
    {
        return $Childbirth;
    }

    public static function toAttr(Childbirth $Childbirth)
    {
        return self::handle($Childbirth);
    }
}
