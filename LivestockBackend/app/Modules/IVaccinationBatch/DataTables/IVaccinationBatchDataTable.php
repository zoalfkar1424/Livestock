<?php


namespace App\Modules\IVaccinationBatch\DataTables;

use App\Helpers\Helper;
use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;
use Illuminate\Http\Request;

class IVaccinationBatchDataTable
{
    public static function toJson(Request $request)
    {
        $query = IVaccinationBatch::select('*')->orderBy("id", 'desc');
        $data = Helper::createDt(
            $query,
            $request,
            function ($query) {
                if (isset(request('filter')['key'])) {
                    $query->where('key', 'like', "%" . request('filter')['key'] . "%");
                }
            }
        );
        return $data;
    }

}
