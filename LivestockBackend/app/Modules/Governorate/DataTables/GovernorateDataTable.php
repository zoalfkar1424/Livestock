<?php


namespace App\Modules\Governorate\DataTables;

use App\Helpers\Helper;
use App\Modules\Governorate\Models\Governorate;
use Illuminate\Http\Request;

class GovernorateDataTable
{
    public static function toJson(Request $request)
    {
        $query = Governorate::select('*')->orderBy("id", 'desc');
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
