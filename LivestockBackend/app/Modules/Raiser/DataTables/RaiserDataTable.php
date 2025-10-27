<?php


namespace App\Modules\Raiser\DataTables;

use App\Helpers\Helper;
use App\Modules\Raiser\Models\Raiser;
use Illuminate\Http\Request;

class RaiserDataTable
{
    public static function toJson(Request $request)
    {
        $query = Raiser::select('*')->orderBy("id", 'desc');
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
