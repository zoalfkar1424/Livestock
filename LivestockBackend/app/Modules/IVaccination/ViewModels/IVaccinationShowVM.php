<?php

namespace App\Modules\IVaccination\ViewModels;

use App\Modules\IVaccination\Models\IVaccination;

class IVaccinationShowVM
{

    public static function toArray(IVaccination $IVaccination)
    {
        return ['IVaccination' => self::handle($IVaccination)];
    }

    public static function handle($IVaccination)
    {
        return $IVaccination;
    }

    public static function toAttr(IVaccination $IVaccination)
    {
        return self::handle($IVaccination);
    }
}
