<?php


namespace App\Modules\Product\Actions;

use App\Helpers\Helper;
use App\Modules\Product\DTO\StoreProductDTO;
use App\Modules\Product\Models\Product;

class StoreProductAction
{

    public static function execute(StoreProductDTO $ProductDTO)
    {
        $Product = new Product($ProductDTO->toArray());
        $Product->save();
        return Helper::createSuccessResponse(['Product' => $Product], 'Added Successfully');
    }
}
