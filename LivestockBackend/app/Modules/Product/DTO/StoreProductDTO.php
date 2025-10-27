<?php


namespace App\Modules\Product\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreProductDTO extends DataTransferObject
{
    /** @var integer $Animal */
    public $Animal;


/** @var integer $IProduct */
    public $IProduct;


/** @var string $ControlDate */
    public $ControlDate;


/** @var integer $Amount */
    public $Amount;


/** @var integer $AmountUnit */
    public $AmountUnit;


/** @var integer $SeasonNum */
    public $SeasonNum;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request)
    {
        return new self([
            "Animal" => $request["Animal"],
            "IProduct" => $request["IProduct"],
            "ControlDate" => $request["ControlDate"],
            "Amount" => $request["Amount"],
            "AmountUnit" => $request["AmountUnit"],
            "SeasonNum" => $request["SeasonNum"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
