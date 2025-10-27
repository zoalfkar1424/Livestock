<?php


namespace App\Modules\IChildbirth\Actions;

use App\Helpers\Helper;
use App\Modules\IChildbirth\DTO\StoreIChildbirthDTO;
use App\Modules\IChildbirth\Models\IChildbirth;

class StoreIChildbirthAction
{

    public static function execute(StoreIChildbirthDTO $IChildbirthDTO)
    {
        $IChildbirth = new IChildbirth($IChildbirthDTO->toArray());
        $IChildbirth->save();
        return Helper::createSuccessResponse(['IChildbirth' => $IChildbirth], 'Added Successfully');
    }
}
