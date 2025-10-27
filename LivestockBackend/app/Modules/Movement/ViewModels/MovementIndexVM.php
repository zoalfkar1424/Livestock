<?php

namespace App\Modules\Movement\ViewModels;

use App\Modules\Movement\Models\Movement;

class MovementIndexVM
{

    public static function toArray()
    {
        return ['Movements' => self::handle()];
    }

    public static function handle()
    {
        $Movements = Movement::all();
        $arr = [];
        foreach ($Movements as $Movement) {
            $MovementVM = new MovementShowVM();
            array_push($arr, $MovementVM->toAttr($Movement));
        }
        return $arr;
    }
}
