<?php


namespace App\Modules\Breed\DataTables;

use App\Helpers\Helper;
use App\Modules\Breed\Models\Breed;
use Illuminate\Http\Request;

class BreedDataTable
{
    public static function toJson(Request $request)
    {
        $query = Breed::select('*')->orderBy("id", 'desc');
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
