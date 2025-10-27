<?php

namespace App\Modules\IVaccination\ViewModels;

use App\Modules\IVaccination\Models\IVaccination;

class IVaccinationIndexVM
{

    public static function toArray()
    {
        return ['IVaccinations' => self::handle()];
    }

    public static function handle()
    {
        $IVaccinations = IVaccination::all();
        $arr = [];
        foreach ($IVaccinations as $IVaccination) {
            $IVaccinationVM = new IVaccinationShowVM();
            array_push($arr, $IVaccinationVM->toAttr($IVaccination));
        }
        return $arr;
    }
}
