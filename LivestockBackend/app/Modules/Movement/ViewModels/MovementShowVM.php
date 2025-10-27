<?php

namespace App\Modules\Movement\ViewModels;

use App\Modules\Movement\Models\Movement;

class MovementShowVM
{

    public static function toArray(Movement $Movement)
    {
        return ['Movement' => self::handle($Movement)];
    }

    public static function handle($Movement)
    {
        return $Movement;
    }

    public static function toAttr(Movement $Movement)
    {
        return self::handle($Movement);
    }
}
