<?php


namespace App\Modules\Childbirth_Newborn\Actions;

use App\Helpers\Helper;
use App\Modules\Childbirth_Newborn\DTO\StoreChildbirth_NewbornDTO;
use App\Modules\Childbirth_Newborn\Models\Childbirth_Newborn;

class StoreChildbirth_NewbornAction
{

    public static function execute(StoreChildbirth_NewbornDTO $Childbirth_NewbornDTO)
    {
        $Childbirth_Newborn = new Childbirth_Newborn($Childbirth_NewbornDTO->toArray());
        $Childbirth_Newborn->save();
        return Helper::createSuccessResponse(['Childbirth_Newborn' => $Childbirth_Newborn], 'Added Successfully');
    }
}
