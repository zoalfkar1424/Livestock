<?php


namespace App\Modules\Region\DataTables;

use App\Helpers\Helper;
use App\Modules\Region\Models\Region;
use Illuminate\Http\Request;

class RegionDataTable
{
    public static function toJson(Request $request)
    {
        $query = Region::select('*')->orderBy("id", 'desc');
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
