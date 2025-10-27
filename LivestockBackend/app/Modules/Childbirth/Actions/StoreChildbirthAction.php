<?php


namespace App\Modules\Childbirth\Actions;

use App\Helpers\Helper;
use App\Modules\Childbirth\DTO\StoreChildbirthDTO;
use App\Modules\Childbirth\Models\Childbirth;

class StoreChildbirthAction
{

    public static function execute(StoreChildbirthDTO $ChildbirthDTO)
    {
        $Childbirth = new Childbirth($ChildbirthDTO->toArray());
        $Childbirth->save();
        return Helper::createSuccessResponse(['Childbirth' => $Childbirth], 'Added Successfully');
    }
}
