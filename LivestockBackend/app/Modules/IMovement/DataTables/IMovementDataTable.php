<?php


namespace App\Modules\IMovement\DataTables;

use App\Helpers\Helper;
use App\Modules\IMovement\Models\IMovement;
use Illuminate\Http\Request;

class IMovementDataTable
{
    public static function toJson(Request $request)
    {
        $query = IMovement::select('*')->orderBy("id", 'desc');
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
