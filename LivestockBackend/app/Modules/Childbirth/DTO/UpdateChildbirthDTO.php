<?php


namespace App\Modules\Childbirth\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateChildbirthDTO extends DataTransferObject
{

    /** @var integer $Animal */
    public $Animal;


/** @var integer $Fertilization */
    public $Fertilization;


/** @var integer $IChildbirth */
    public $IChildbirth;


/** @var string $ChildbirthDate */
    public $ChildbirthDate;


/** @var integer $SeasonNum */
    public $SeasonNum;


/** @var integer $TwinsNum */
    public $TwinsNum;


/** @var string $Notes */
    public $Notes;


/** @var integer $EntryPoint */
    public $EntryPoint;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var string $SupposedChildbirthDate */
    public $SupposedChildbirthDate;


/** @var integer $ChildbirthEmployee */
    public $ChildbirthEmployee;




    public static function fromRequest($request, $Childbirth)
    {
        return new self([
            "Animal" => isset($request["Animal"]) ? $request["Animal"] : $Childbirth->Animal,
            "Fertilization" => isset($request["Fertilization"]) ? $request["Fertilization"] : $Childbirth->Fertilization,
            "IChildbirth" => isset($request["IChildbirth"]) ? $request["IChildbirth"] : $Childbirth->IChildbirth,
            "ChildbirthDate" => isset($request["ChildbirthDate"]) ? $request["ChildbirthDate"] : $Childbirth->ChildbirthDate,
            "SeasonNum" => isset($request["SeasonNum"]) ? $request["SeasonNum"] : $Childbirth->SeasonNum,
            "TwinsNum" => isset($request["TwinsNum"]) ? $request["TwinsNum"] : $Childbirth->TwinsNum,
            "Notes" => isset($request["Notes"]) ? $request["Notes"] : $Childbirth->Notes,
            "EntryPoint" => isset($request["EntryPoint"]) ? $request["EntryPoint"] : $Childbirth->EntryPoint,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Childbirth->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Childbirth->UpdateUser,
            "SupposedChildbirthDate" => isset($request["SupposedChildbirthDate"]) ? $request["SupposedChildbirthDate"] : $Childbirth->SupposedChildbirthDate,
            "ChildbirthEmployee" => isset($request["ChildbirthEmployee"]) ? $request["ChildbirthEmployee"] : $Childbirth->ChildbirthEmployee,

        ]);
    }
}
