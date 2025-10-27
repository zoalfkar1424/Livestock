<?php

namespace App\Modules\Childbirth_Newborn\ViewModels;

use App\Modules\Childbirth_Newborn\Models\Childbirth_Newborn;

class Childbirth_NewbornShowVM
{

    public static function toArray(Childbirth_Newborn $Childbirth_Newborn)
    {
        return ['Childbirth_Newborn' => self::handle($Childbirth_Newborn)];
    }

    public static function handle($Childbirth_Newborn)
    {
        return $Childbirth_Newborn;
    }

    public static function toAttr(Childbirth_Newborn $Childbirth_Newborn)
    {
        return self::handle($Childbirth_Newborn);
    }
}
