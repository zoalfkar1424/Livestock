<?php

namespace App\Modules\Raiser\ViewModels;

use App\Modules\Raiser\Models\Raiser;

class RaiserIndexVM
{

    public static function toArray()
    {
        return ['Raisers' => self::handle()];
    }

    public static function handle()
    {
        $Raisers = Raiser::all();
        $arr = [];
        foreach ($Raisers as $Raiser) {
            $RaiserVM = new RaiserShowVM();
            array_push($arr, $RaiserVM->toAttr($Raiser));
        }
        return $arr;
    }
}
