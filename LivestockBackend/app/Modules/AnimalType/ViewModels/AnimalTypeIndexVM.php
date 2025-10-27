<?php

namespace App\Modules\AnimalType\ViewModels;

use App\Modules\AnimalType\Models\AnimalType;

class AnimalTypeIndexVM
{

    public static function toArray()
    {
        return ['AnimalTypes' => self::handle()];
    }

    public static function handle()
    {
        $AnimalTypes = AnimalType::all();
        $arr = [];
        foreach ($AnimalTypes as $AnimalType) {
            $AnimalTypeVM = new AnimalTypeShowVM();
            array_push($arr, $AnimalTypeVM->toAttr($AnimalType));
        }
        return $arr;
    }
}
