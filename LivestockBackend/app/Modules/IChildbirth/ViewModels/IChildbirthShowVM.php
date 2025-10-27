<?php

namespace App\Modules\IChildbirth\ViewModels;

use App\Modules\IChildbirth\Models\IChildbirth;

class IChildbirthShowVM
{

    public static function toArray(IChildbirth $IChildbirth)
    {
        return ['IChildbirth' => self::handle($IChildbirth)];
    }

    public static function handle($IChildbirth)
    {
        return $IChildbirth;
    }

    public static function toAttr(IChildbirth $IChildbirth)
    {
        return self::handle($IChildbirth);
    }
}
