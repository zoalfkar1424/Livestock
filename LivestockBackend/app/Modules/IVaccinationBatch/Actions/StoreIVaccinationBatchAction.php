<?php


namespace App\Modules\IVaccinationBatch\Actions;

use App\Helpers\Helper;
use App\Modules\IVaccinationBatch\DTO\StoreIVaccinationBatchDTO;
use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;

class StoreIVaccinationBatchAction
{

    public static function execute(StoreIVaccinationBatchDTO $IVaccinationBatchDTO)
    {
        $IVaccinationBatch = new IVaccinationBatch($IVaccinationBatchDTO->toArray());
        $IVaccinationBatch->save();
        return Helper::createSuccessResponse(['IVaccinationBatch' => $IVaccinationBatch], 'Added Successfully');
    }
}
