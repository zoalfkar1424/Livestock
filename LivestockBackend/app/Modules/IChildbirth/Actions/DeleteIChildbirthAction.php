<?php


namespace App\Modules\IChildbirth\Actions;

use App\Helpers\Helper;
use App\Modules\IChildbirth\Models\IChildbirth;

class DeleteIChildbirthAction
{
    public static function execute(IChildbirth $IChildbirth)
    {
        $IChildbirth->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
