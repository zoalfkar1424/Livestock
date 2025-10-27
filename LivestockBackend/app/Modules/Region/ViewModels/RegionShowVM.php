<?php

namespace App\Modules\Region\ViewModels;

use App\Modules\Region\Models\Region;

class RegionShowVM
{

    public static function toArray(Region $Region)
    {
        return ['Region' => self::handle($Region)];
    }

    public static function handle($Region)
    {
        return $Region;
    }

    public static function toAttr(Region $Region)
    {
        return self::handle($Region);
    }
}
