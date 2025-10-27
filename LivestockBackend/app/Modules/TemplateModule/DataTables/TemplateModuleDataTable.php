<?php


namespace App\Modules\TemplateModule\DataTables;

use App\Helpers\Helper;
use App\Modules\TemplateModule\Models\TemplateModule;
use Illuminate\Http\Request;

class TemplateModuleDataTable
{
    public static function toJson(Request $request)
    {
        $query = TemplateModule::select('*')->orderBy("id", 'desc');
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
