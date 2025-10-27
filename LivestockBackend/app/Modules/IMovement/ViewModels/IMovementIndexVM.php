<?php

namespace App\Modules\IMovement\ViewModels;

use App\Modules\IMovement\Models\IMovement;

class IMovementIndexVM
{

    public static function toArray()
    {
        return ['IMovements' => self::handle()];
    }

    public static function handle()
    {
        $IMovements = IMovement::all();
        $arr = [];
        foreach ($IMovements as $IMovement) {
            $IMovementVM = new IMovementShowVM();
            array_push($arr, $IMovementVM->toAttr($IMovement));
        }
        return $arr;
    }
}
