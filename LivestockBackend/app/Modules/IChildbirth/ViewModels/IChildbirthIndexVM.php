<?php

namespace App\Modules\IChildbirth\ViewModels;

use App\Modules\IChildbirth\Models\IChildbirth;

class IChildbirthIndexVM
{

    public static function toArray()
    {
        return ['IChildbirths' => self::handle()];
    }

    public static function handle()
    {
        $IChildbirths = IChildbirth::all();
        $arr = [];
        foreach ($IChildbirths as $IChildbirth) {
            $IChildbirthVM = new IChildbirthShowVM();
            array_push($arr, $IChildbirthVM->toAttr($IChildbirth));
        }
        return $arr;
    }
}
