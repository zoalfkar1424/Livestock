<?php

namespace App\Modules\IProduct\ViewModels;

use App\Modules\IProduct\Models\IProduct;

class IProductIndexVM
{

    public static function toArray()
    {
        return ['IProducts' => self::handle()];
    }

    public static function handle()
    {
        $IProducts = IProduct::all();
        $arr = [];
        foreach ($IProducts as $IProduct) {
            $IProductVM = new IProductShowVM();
            array_push($arr, $IProductVM->toAttr($IProduct));
        }
        return $arr;
    }
}
