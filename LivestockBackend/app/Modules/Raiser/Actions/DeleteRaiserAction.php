<?php


namespace App\Modules\Raiser\Actions;

use App\Helpers\Helper;
use App\Modules\Raiser\Models\Raiser;

class DeleteRaiserAction
{
    public static function execute(Raiser $Raiser)
    {
        $Raiser->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
