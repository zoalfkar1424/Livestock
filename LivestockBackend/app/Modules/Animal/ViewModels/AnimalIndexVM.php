<?php

namespace App\Modules\Animal\ViewModels;

use App\Modules\Animal\Models\Animal;

class AnimalIndexVM
{

    public static function toArray()
    {
        return ['Animals' => self::handle()];
    }

    public static function handle()
    {
        $Animals = Animal::all();
        $arr = [];
        foreach ($Animals as $Animal) {
            $AnimalVM = new AnimalShowVM();
            array_push($arr, $AnimalVM->toAttr($Animal));
        }
        return $arr;
    }
}
