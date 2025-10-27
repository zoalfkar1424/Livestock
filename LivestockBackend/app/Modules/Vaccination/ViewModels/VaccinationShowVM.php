<?php

namespace App\Modules\Vaccination\ViewModels;

use App\Modules\Vaccination\Models\Vaccination;

class VaccinationShowVM
{

    public static function toArray(Vaccination $Vaccination)
    {
        return ['Vaccination' => self::handle($Vaccination)];
    }

    public static function handle($Vaccination)
    {
        return $Vaccination;
    }

    public static function toAttr(Vaccination $Vaccination)
    {
        return self::handle($Vaccination);
    }
}
