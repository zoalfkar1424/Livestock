<?php


namespace App\Modules\IVaccinationBatch\Actions;

use App\Helpers\Helper;
use App\Modules\IVaccinationBatch\DTO\StoreIVaccinationBatchDTO;
use App\Modules\IVaccinationBatch\DTO\UpdateIVaccinationBatchDTO;
use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;
use Illuminate\Support\Facades\Auth;

class UpdateIVaccinationBatchAction
{
    public static function execute(IVaccinationBatch $IVaccinationBatch, UpdateIVaccinationBatchDTO $updateIVaccinationBatchDTO)
    {
        $IVaccinationBatch->update($updateIVaccinationBatchDTO->toArray());
        return Helper::createSuccessResponse(['IVaccinationBatch' => $IVaccinationBatch], 'Updated Successfully');
    }

}
