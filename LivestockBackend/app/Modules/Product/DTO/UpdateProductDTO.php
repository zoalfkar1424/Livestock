<?php


namespace App\Modules\Product\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateProductDTO extends DataTransferObject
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




    public static function fromRequest($request, $Product)
    {
        return new self([
            "Animal" => isset($request["Animal"]) ? $request["Animal"] : $Product->Animal,
            "IProduct" => isset($request["IProduct"]) ? $request["IProduct"] : $Product->IProduct,
            "ControlDate" => isset($request["ControlDate"]) ? $request["ControlDate"] : $Product->ControlDate,
            "Amount" => isset($request["Amount"]) ? $request["Amount"] : $Product->Amount,
            "AmountUnit" => isset($request["AmountUnit"]) ? $request["AmountUnit"] : $Product->AmountUnit,
            "SeasonNum" => isset($request["SeasonNum"]) ? $request["SeasonNum"] : $Product->SeasonNum,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Product->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Product->UpdateUser,

        ]);
    }
}
