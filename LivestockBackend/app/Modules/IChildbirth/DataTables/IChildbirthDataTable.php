<?php


namespace App\Modules\IChildbirth\DataTables;

use App\Helpers\Helper;
use App\Modules\IChildbirth\Models\IChildbirth;
use Illuminate\Http\Request;

class IChildbirthDataTable
{
    public static function toJson(Request $request)
    {
        $query = IChildbirth::select('*')->orderBy("id", 'desc');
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
