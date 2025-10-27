<?php


namespace App\Modules\Village\DataTables;

use App\Helpers\Helper;
use App\Modules\Village\Models\Village;
use Illuminate\Http\Request;

class VillageDataTable
{
    public static function toJson(Request $request)
    {
        $query = Village::select('*')->orderBy("id", 'desc');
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
