<?php

namespace App\Modules\Village\ViewModels;

use App\Modules\Village\Models\Village;

class VillageShowVM
{

    public static function toArray(Village $Village)
    {
        return ['Village' => self::handle($Village)];
    }

    public static function handle($Village)
    {
        return $Village;
    }

    public static function toAttr(Village $Village)
    {
        return self::handle($Village);
    }
}
