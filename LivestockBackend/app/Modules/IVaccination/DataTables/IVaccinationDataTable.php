<?php


namespace App\Modules\IVaccination\DataTables;

use App\Helpers\Helper;
use App\Modules\IVaccination\Models\IVaccination;
use Illuminate\Http\Request;

class IVaccinationDataTable
{
    public static function toJson(Request $request)
    {
        $query = IVaccination::select('*')->orderBy("id", 'desc');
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
