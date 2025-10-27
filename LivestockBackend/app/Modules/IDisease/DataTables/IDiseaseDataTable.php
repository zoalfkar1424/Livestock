<?php


namespace App\Modules\IDisease\DataTables;

use App\Helpers\Helper;
use App\Modules\IDisease\Models\IDisease;
use Illuminate\Http\Request;

class IDiseaseDataTable
{
    public static function toJson(Request $request)
    {
        $query = IDisease::select('*')->orderBy("id", 'desc');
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
