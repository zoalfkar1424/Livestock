<?php


namespace App\Modules\Childbirth\DataTables;

use App\Helpers\Helper;
use App\Modules\Childbirth\Models\Childbirth;
use Illuminate\Http\Request;

class ChildbirthDataTable
{
    public static function toJson(Request $request)
    {
        $query = Childbirth::select('*')->orderBy("id", 'desc');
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
