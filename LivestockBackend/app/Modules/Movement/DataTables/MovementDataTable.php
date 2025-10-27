<?php


namespace App\Modules\Movement\DataTables;

use App\Helpers\Helper;
use App\Modules\Movement\Models\Movement;
use Illuminate\Http\Request;

class MovementDataTable
{
    public static function toJson(Request $request)
    {
        $query = Movement::select('*')->orderBy("id", 'desc');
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
