<?php


namespace App\Modules\DiseaseCategory\DataTables;

use App\Helpers\Helper;
use App\Modules\DiseaseCategory\Models\DiseaseCategory;
use Illuminate\Http\Request;

class DiseaseCategoryDataTable
{
    public static function toJson(Request $request)
    {
        $query = DiseaseCategory::select('*')->orderBy("id", 'desc');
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
