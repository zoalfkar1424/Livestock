<?php

namespace App\Modules\Raiser\ViewModels;

use App\Modules\Raiser\Models\Raiser;

class RaiserShowVM
{

    public static function toArray(Raiser $Raiser)
    {
        return ['Raiser' => self::handle($Raiser)];
    }

    public static function handle($Raiser)
    {
        return $Raiser;
    }

    public static function toAttr(Raiser $Raiser)
    {
        return self::handle($Raiser);
    }
}
