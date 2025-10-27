<?php


namespace App\Modules\Disease\DataTables;

use App\Helpers\Helper;
use App\Modules\Disease\Models\Disease;
use Illuminate\Http\Request;

class DiseaseDataTable
{
    public static function toJson(Request $request)
    {
        $query = Disease::select('*')->orderBy("id", 'desc');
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
