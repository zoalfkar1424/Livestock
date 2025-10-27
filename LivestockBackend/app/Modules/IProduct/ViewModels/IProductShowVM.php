<?php

namespace App\Modules\IProduct\ViewModels;

use App\Modules\IProduct\Models\IProduct;

class IProductShowVM
{

    public static function toArray(IProduct $IProduct)
    {
        return ['IProduct' => self::handle($IProduct)];
    }

    public static function handle($IProduct)
    {
        return $IProduct;
    }

    public static function toAttr(IProduct $IProduct)
    {
        return self::handle($IProduct);
    }
}
