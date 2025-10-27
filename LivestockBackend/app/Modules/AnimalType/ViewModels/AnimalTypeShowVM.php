<?php

namespace App\Modules\AnimalType\ViewModels;

use App\Modules\AnimalType\Models\AnimalType;

class AnimalTypeShowVM
{

    public static function toArray(AnimalType $AnimalType)
    {
        return ['AnimalType' => self::handle($AnimalType)];
    }

    public static function handle($AnimalType)
    {
        return $AnimalType;
    }

    public static function toAttr(AnimalType $AnimalType)
    {
        return self::handle($AnimalType);
    }
}
