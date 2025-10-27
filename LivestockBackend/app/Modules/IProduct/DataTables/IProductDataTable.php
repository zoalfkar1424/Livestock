<?php


namespace App\Modules\IProduct\DataTables;

use App\Helpers\Helper;
use App\Modules\IProduct\Models\IProduct;
use Illuminate\Http\Request;

class IProductDataTable
{
    public static function toJson(Request $request)
    {
        $query = IProduct::select('*')->orderBy("id", 'desc');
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
