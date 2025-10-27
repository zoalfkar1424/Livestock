<?php

namespace App\Modules\Animal\ViewModels;

use App\Modules\Animal\Models\Animal;

class AnimalShowVM
{

    public static function toArray(Animal $Animal)
    {
        return ['Animal' => self::handle($Animal)];
    }

    public static function handle($Animal)
    {
        return $Animal;
    }

    public static function toAttr(Animal $Animal)
    {
        return self::handle($Animal);
    }
}
