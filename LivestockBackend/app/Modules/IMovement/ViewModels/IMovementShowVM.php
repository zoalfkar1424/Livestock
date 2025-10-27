<?php

namespace App\Modules\IMovement\ViewModels;

use App\Modules\IMovement\Models\IMovement;

class IMovementShowVM
{

    public static function toArray(IMovement $IMovement)
    {
        return ['IMovement' => self::handle($IMovement)];
    }

    public static function handle($IMovement)
    {
        return $IMovement;
    }

    public static function toAttr(IMovement $IMovement)
    {
        return self::handle($IMovement);
    }
}
