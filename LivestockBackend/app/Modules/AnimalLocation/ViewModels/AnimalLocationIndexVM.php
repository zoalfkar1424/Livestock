<?php

namespace App\Modules\AnimalLocation\ViewModels;

use App\Modules\AnimalLocation\Models\AnimalLocation;

class AnimalLocationIndexVM
{

    public static function toArray()
    {
        return ['AnimalLocations' => self::handle()];
    }

    public static function handle()
    {
        $AnimalLocations = AnimalLocation::all();
        $arr = [];
        foreach ($AnimalLocations as $AnimalLocation) {
            $AnimalLocationVM = new AnimalLocationShowVM();
            array_push($arr, $AnimalLocationVM->toAttr($AnimalLocation));
        }
        return $arr;
    }
}
