<?php


namespace App\Modules\Raiser\Actions;

use App\Helpers\Helper;
use App\Modules\Raiser\DTO\StoreRaiserDTO;
use App\Modules\Raiser\Models\Raiser;

class StoreRaiserAction
{

    public static function execute(StoreRaiserDTO $RaiserDTO)
    {
        $Raiser = new Raiser($RaiserDTO->toArray());
        $Raiser->save();
        return Helper::createSuccessResponse(['Raiser' => $Raiser], 'Added Successfully');
    }
}
