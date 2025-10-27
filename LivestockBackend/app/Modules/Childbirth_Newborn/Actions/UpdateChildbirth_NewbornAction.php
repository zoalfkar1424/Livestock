<?php


namespace App\Modules\Childbirth_Newborn\Actions;

use App\Helpers\Helper;
use App\Modules\Childbirth_Newborn\DTO\StoreChildbirth_NewbornDTO;
use App\Modules\Childbirth_Newborn\DTO\UpdateChildbirth_NewbornDTO;
use App\Modules\Childbirth_Newborn\Models\Childbirth_Newborn;
use Illuminate\Support\Facades\Auth;

class UpdateChildbirth_NewbornAction
{
    public static function execute(Childbirth_Newborn $Childbirth_Newborn, UpdateChildbirth_NewbornDTO $updateChildbirth_NewbornDTO)
    {
        $Childbirth_Newborn->update($updateChildbirth_NewbornDTO->toArray());
        return Helper::createSuccessResponse(['Childbirth_Newborn' => $Childbirth_Newborn], 'Updated Successfully');
    }

}
