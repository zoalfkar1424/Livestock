<?php

namespace App\Modules\Breed\ViewModels;

use App\Modules\Breed\Models\Breed;

class BreedShowVM
{

    public static function toArray(Breed $Breed)
    {
        return ['Breed' => self::handle($Breed)];
    }

    public static function handle($Breed)
    {
        return $Breed;
    }

    public static function toAttr(Breed $Breed)
    {
        return self::handle($Breed);
    }
}
