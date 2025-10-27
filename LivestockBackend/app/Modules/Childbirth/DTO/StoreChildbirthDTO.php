<?php


namespace App\Modules\Childbirth\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreChildbirthDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "Animal" => $request["Animal"],
            "Fertilization" => $request["Fertilization"],
            "IChildbirth" => $request["IChildbirth"],
            "ChildbirthDate" => $request["ChildbirthDate"],
            "SeasonNum" => $request["SeasonNum"],
            "TwinsNum" => $request["TwinsNum"],
            "Notes" => $request["Notes"],
            "EntryPoint" => $request["EntryPoint"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "SupposedChildbirthDate" => $request["SupposedChildbirthDate"],
            "ChildbirthEmployee" => $request["ChildbirthEmployee"],

        ]);
    }
}
