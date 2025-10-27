<?php


namespace App\Modules\IProduct\Actions;

use App\Helpers\Helper;
use App\Modules\IProduct\DTO\StoreIProductDTO;
use App\Modules\IProduct\Models\IProduct;

class StoreIProductAction
{

    public static function execute(StoreIProductDTO $IProductDTO)
    {
        $IProduct = new IProduct($IProductDTO->toArray());
        $IProduct->save();
        return Helper::createSuccessResponse(['IProduct' => $IProduct], 'Added Successfully');
    }
}
