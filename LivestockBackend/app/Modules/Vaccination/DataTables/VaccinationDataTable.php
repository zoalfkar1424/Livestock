<?php


namespace App\Modules\Vaccination\DataTables;

use App\Helpers\Helper;
use App\Modules\Vaccination\Models\Vaccination;
use Illuminate\Http\Request;

class VaccinationDataTable
{
    public static function toJson(Request $request)
    {
        $query = Vaccination::select('*')->orderBy("id", 'desc');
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
