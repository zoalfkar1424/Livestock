<?php


namespace App\Modules\IProduct\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateIProductDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var integer $Unit */
    public $Unit;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $IProduct)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $IProduct->Name,
            "Unit" => isset($request["Unit"]) ? $request["Unit"] : $IProduct->Unit,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $IProduct->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $IProduct->UpdateUser,

        ]);
    }
}
