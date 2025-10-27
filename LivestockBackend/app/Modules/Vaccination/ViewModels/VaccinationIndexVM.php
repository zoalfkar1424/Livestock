<?php

namespace App\Modules\Vaccination\ViewModels;

use App\Modules\Vaccination\Models\Vaccination;

class VaccinationIndexVM
{

    public static function toArray()
    {
        return ['Vaccinations' => self::handle()];
    }

    public static function handle()
    {
        $Vaccinations = Vaccination::all();
        $arr = [];
        foreach ($Vaccinations as $Vaccination) {
            $VaccinationVM = new VaccinationShowVM();
            array_push($arr, $VaccinationVM->toAttr($Vaccination));
        }
        return $arr;
    }
}
