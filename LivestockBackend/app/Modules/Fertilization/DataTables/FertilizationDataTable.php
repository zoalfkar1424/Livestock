<?php


namespace App\Modules\Fertilization\DataTables;

use App\Helpers\Helper;
use App\Modules\Fertilization\Models\Fertilization;
use Illuminate\Http\Request;

class FertilizationDataTable
{
    public static function toJson(Request $request)
    {
        $query = Fertilization::select('*')->orderBy("id", 'desc');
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
