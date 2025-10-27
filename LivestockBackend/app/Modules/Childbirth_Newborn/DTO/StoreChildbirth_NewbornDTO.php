<?php


namespace App\Modules\Childbirth_Newborn\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreChildbirth_NewbornDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "ChildbirthId" => $request["ChildbirthId"],
            "AnimalId" => $request["AnimalId"],
            "Weight" => $request["Weight"],
            "Gender" => $request["Gender"],
            "NewbornStatus" => $request["NewbornStatus"],
            "Notes" => $request["Notes"],

        ]);
    }
}
