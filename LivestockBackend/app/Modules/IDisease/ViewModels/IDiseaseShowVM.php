<?php

namespace App\Modules\IDisease\ViewModels;

use App\Modules\IDisease\Models\IDisease;

class IDiseaseShowVM
{

    public static function toArray(IDisease $IDisease)
    {
        return ['IDisease' => self::handle($IDisease)];
    }

    public static function handle($IDisease)
    {
        return $IDisease;
    }

    public static function toAttr(IDisease $IDisease)
    {
        return self::handle($IDisease);
    }
}
