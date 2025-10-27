<?php


namespace App\Modules\IDisease\Actions;

use App\Helpers\Helper;
use App\Modules\IDisease\DTO\StoreIDiseaseDTO;
use App\Modules\IDisease\Models\IDisease;

class StoreIDiseaseAction
{

    public static function execute(StoreIDiseaseDTO $IDiseaseDTO)
    {
        $IDisease = new IDisease($IDiseaseDTO->toArray());
        $IDisease->save();
        return Helper::createSuccessResponse(['IDisease' => $IDisease], 'Added Successfully');
    }
}
