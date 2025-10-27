<?php

namespace App\Modules\Childbirth_Newborn\ViewModels;

use App\Modules\Childbirth_Newborn\Models\Childbirth_Newborn;

class Childbirth_NewbornIndexVM
{

    public static function toArray()
    {
        return ['Childbirth_Newborns' => self::handle()];
    }

    public static function handle()
    {
        $Childbirth_Newborns = Childbirth_Newborn::all();
        $arr = [];
        foreach ($Childbirth_Newborns as $Childbirth_Newborn) {
            $Childbirth_NewbornVM = new Childbirth_NewbornShowVM();
            array_push($arr, $Childbirth_NewbornVM->toAttr($Childbirth_Newborn));
        }
        return $arr;
    }
}
