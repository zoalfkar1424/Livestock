<?php


namespace App\Modules\Auth\Admin\Datatables;

use App\Helpers\Helper;
use App\Modules\Auth\Admin\Models\Admin;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdminDataTable
{
    public static function toJson(Request $request)
    {
        $data = Admin::select('*')->with(['roles']);
        $data = Helper::createDt(
            $data,
            $request,
            function ($query) {
                if (isset(request('search')['value'])) {
                    $query->where('name', 'like', "%" . request('search')['value'] . "%")
                        ->orWhere('email', 'like', "%" . request('search')['value'] . "%");
                }

                if (isset(request('filter')['name'])) {
                    $query->where('name', 'like', "%" . request('filter')['name'] . "%");
                }

                if (isset(request('filter')['email'])) {
                    $query->where('email', 'like', "%" . request('filter')['email'] . "%");
                }

            }
        );
        return $data;
    }

}
