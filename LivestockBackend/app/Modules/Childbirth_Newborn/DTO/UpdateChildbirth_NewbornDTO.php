<?php


namespace App\Modules\Childbirth_Newborn\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateChildbirth_NewbornDTO extends DataTransferObject
{

    /** @var integer $ChildbirthId */
    public $ChildbirthId;


/** @var integer $AnimalId */
    public $AnimalId;


/** @var integer $Weight */
    public $Weight;


/** @var integer $Gender */
    public $Gender;


/** @var integer $NewbornStatus */
    public $NewbornStatus;


/** @var string $Notes */
    public $Notes;




    public static function fromRequest($request, $Childbirth_Newborn)
    {
        return new self([
            "ChildbirthId" => isset($request["ChildbirthId"]) ? $request["ChildbirthId"] : $Childbirth_Newborn->ChildbirthId,
            "AnimalId" => isset($request["AnimalId"]) ? $request["AnimalId"] : $Childbirth_Newborn->AnimalId,
            "Weight" => isset($request["Weight"]) ? $request["Weight"] : $Childbirth_Newborn->Weight,
            "Gender" => isset($request["Gender"]) ? $request["Gender"] : $Childbirth_Newborn->Gender,
            "NewbornStatus" => isset($request["NewbornStatus"]) ? $request["NewbornStatus"] : $Childbirth_Newborn->NewbornStatus,
            "Notes" => isset($request["Notes"]) ? $request["Notes"] : $Childbirth_Newborn->Notes,

        ]);
    }
}
