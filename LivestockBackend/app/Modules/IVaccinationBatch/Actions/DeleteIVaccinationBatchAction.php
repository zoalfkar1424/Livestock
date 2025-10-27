<?php


namespace App\Modules\IVaccinationBatch\Actions;

use App\Helpers\Helper;
use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;

class DeleteIVaccinationBatchAction
{
    public static function execute(IVaccinationBatch $IVaccinationBatch)
    {
        $IVaccinationBatch->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
