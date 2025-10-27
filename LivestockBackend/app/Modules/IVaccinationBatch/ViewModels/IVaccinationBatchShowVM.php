<?php

namespace App\Modules\IVaccinationBatch\ViewModels;

use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;

class IVaccinationBatchShowVM
{

    public static function toArray(IVaccinationBatch $IVaccinationBatch)
    {
        return ['IVaccinationBatch' => self::handle($IVaccinationBatch)];
    }

    public static function handle($IVaccinationBatch)
    {
        return $IVaccinationBatch;
    }

    public static function toAttr(IVaccinationBatch $IVaccinationBatch)
    {
        return self::handle($IVaccinationBatch);
    }
}
