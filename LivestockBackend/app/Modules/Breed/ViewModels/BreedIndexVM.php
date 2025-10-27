<?php

namespace App\Modules\Breed\ViewModels;

use App\Modules\Breed\Models\Breed;

class BreedIndexVM
{

    public static function toArray()
    {
        return ['Breeds' => self::handle()];
    }

    public static function handle()
    {
        $Breeds = Breed::all();
        $arr = [];
        foreach ($Breeds as $Breed) {
            $BreedVM = new BreedShowVM();
            array_push($arr, $BreedVM->toAttr($Breed));
        }
        return $arr;
    }
}
