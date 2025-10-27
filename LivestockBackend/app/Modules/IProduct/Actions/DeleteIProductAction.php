<?php


namespace App\Modules\IProduct\Actions;

use App\Helpers\Helper;
use App\Modules\IProduct\Models\IProduct;

class DeleteIProductAction
{
    public static function execute(IProduct $IProduct)
    {
        $IProduct->delete();
        return Helper::createSuccessResponse([], 'Deleted Successfully');
    }

}
