<?php


namespace App\Modules\AnimalLocation\DataTables;

use App\Helpers\Helper;
use App\Modules\AnimalLocation\Models\AnimalLocation;
use Illuminate\Http\Request;

class AnimalLocationDataTable
{
    public static function toJson(Request $request)
    {
        $query = AnimalLocation::select('*')->orderBy("id", 'desc');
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
