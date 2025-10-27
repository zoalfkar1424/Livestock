<?php

namespace App\Modules\AnimalLocation\ViewModels;

use App\Modules\AnimalLocation\Models\AnimalLocation;

class AnimalLocationShowVM
{

    public static function toArray(AnimalLocation $AnimalLocation)
    {
        return ['AnimalLocation' => self::handle($AnimalLocation)];
    }

    public static function handle($AnimalLocation)
    {
        return $AnimalLocation;
    }

    public static function toAttr(AnimalLocation $AnimalLocation)
    {
        return self::handle($AnimalLocation);
    }
}
