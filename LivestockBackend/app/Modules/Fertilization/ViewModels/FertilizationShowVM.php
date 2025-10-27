<?php

namespace App\Modules\Fertilization\ViewModels;

use App\Modules\Fertilization\Models\Fertilization;

class FertilizationShowVM
{

    public static function toArray(Fertilization $Fertilization)
    {
        return ['Fertilization' => self::handle($Fertilization)];
    }

    public static function handle($Fertilization)
    {
        return $Fertilization;
    }

    public static function toAttr(Fertilization $Fertilization)
    {
        return self::handle($Fertilization);
    }
}
