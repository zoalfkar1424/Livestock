<?php


namespace App\Modules\Childbirth\Actions;

use App\Helpers\Helper;
use App\Modules\Childbirth\DTO\StoreChildbirthDTO;
use App\Modules\Childbirth\DTO\UpdateChildbirthDTO;
use App\Modules\Childbirth\Models\Childbirth;
use Illuminate\Support\Facades\Auth;

class UpdateChildbirthAction
{
    public static function execute(Childbirth $Childbirth, UpdateChildbirthDTO $updateChildbirthDTO)
    {
        $Childbirth->update($updateChildbirthDTO->toArray());
        return Helper::createSuccessResponse(['Childbirth' => $Childbirth], 'Updated Successfully');
    }

}
