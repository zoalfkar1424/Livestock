<?php


namespace App\Modules\Product\DataTables;

use App\Helpers\Helper;
use App\Modules\Product\Models\Product;
use Illuminate\Http\Request;

class ProductDataTable
{
    public static function toJson(Request $request)
    {
        $query = Product::select('*')->orderBy("id", 'desc');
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
