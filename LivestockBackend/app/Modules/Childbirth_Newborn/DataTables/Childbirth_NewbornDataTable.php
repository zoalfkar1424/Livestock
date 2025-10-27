<?php


namespace App\Modules\Childbirth_Newborn\DataTables;

use App\Helpers\Helper;
use App\Modules\Childbirth_Newborn\Models\Childbirth_Newborn;
use Illuminate\Http\Request;

class Childbirth_NewbornDataTable
{
    public static function toJson(Request $request)
    {
        $query = Childbirth_Newborn::select('*')->orderBy("id", 'desc');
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
