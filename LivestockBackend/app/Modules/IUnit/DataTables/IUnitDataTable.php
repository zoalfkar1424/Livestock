<?php


namespace App\Modules\IUnit\DataTables;

use App\Helpers\Helper;
use App\Modules\IUnit\Models\IUnit;
use Illuminate\Http\Request;

class IUnitDataTable
{
    public static function toJson(Request $request)
    {
        $query = IUnit::select('*')->orderBy("id", 'desc');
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
