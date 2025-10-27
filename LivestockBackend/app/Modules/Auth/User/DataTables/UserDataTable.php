<?php


namespace App\Modules\Auth\User\DataTables;

use App\Helpers\Helper;
use App\Modules\Auth\User\Models\User;
use App\Modules\Breed\Models\Breed;
use Illuminate\Http\Request;

class UserDataTable
{
    public static function toJson(Request $request)
    {
        $query = User::select('*')->with(['governorate'])->orderBy("id", 'desc');
        $data = Helper::createDt(
            $query,
            $request,
            function ($query) {
                if (isset(request('search')['value'])) {
                    $query->where('fname', 'like', "%" . request('search')['value'] . "%")
                        ->orWhere('mname', 'like', "%" . request('search')['value'] . "%")
                        ->orWhere('lname', 'like', "%" . request('search')['value'] . "%")
                        ->orWhere('email', 'like', "%" . request('search')['value'] . "%")
                        ->orWhere('phone', 'like', "%" . request('search')['value'] . "%");
                }

                if (isset(request('filter')['fname'])) {
                    $query->where('fname', 'like', "%" . request('filter')['fname'] . "%");
                }

                if (isset(request('filter')['mname'])) {
                    $query->where('mname', 'like', "%" . request('filter')['mname'] . "%");
                }

                if (isset(request('filter')['lname'])) {
                    $query->where('lname', 'like', "%" . request('filter')['lname'] . "%");
                }

                if (isset(request('filter')['phone'])) {
                    $query->where('phone', 'like', "%" . request('filter')['phone'] . "%");
                }

                if (isset(request('filter')['has_fcm'])) {
                    $query->whereNotNull('fcm_token');
                }
            }
        );
        return $data;
    }

}
