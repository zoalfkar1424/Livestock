<?php

namespace App\Modules\Childbirth\ViewModels;

use App\Modules\Childbirth\Models\Childbirth;

class ChildbirthIndexVM
{

    public static function toArray()
    {
        return ['Childbirths' => self::handle()];
    }

    public static function handle()
    {
        $Childbirths = Childbirth::all();
        $arr = [];
        foreach ($Childbirths as $Childbirth) {
            $ChildbirthVM = new ChildbirthShowVM();
            array_push($arr, $ChildbirthVM->toAttr($Childbirth));
        }
        return $arr;
    }
}
