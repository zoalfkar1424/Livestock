<?php

namespace App\Modules\IVaccinationBatch\ViewModels;

use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;

class IVaccinationBatchIndexVM
{

    public static function toArray()
    {
        return ['IVaccinationBatchs' => self::handle()];
    }

    public static function handle()
    {
        $IVaccinationBatchs = IVaccinationBatch::all();
        $arr = [];
        foreach ($IVaccinationBatchs as $IVaccinationBatch) {
            $IVaccinationBatchVM = new IVaccinationBatchShowVM();
            array_push($arr, $IVaccinationBatchVM->toAttr($IVaccinationBatch));
        }
        return $arr;
    }
}
