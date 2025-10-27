<?php


namespace App\Modules\Animal\DataTables;

use App\Helpers\Helper;
use App\Modules\Animal\Models\Animal;
use Illuminate\Http\Request;

class AnimalDataTable
{
    public static function toJson(Request $request)
    {
        $query = Animal::select('*')->orderBy("id", 'desc');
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
