<?php


namespace App\Modules\Governorate\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreGovernorateDTO extends DataTransferObject
{
    /** @var string $Name */
    public $Name;


/** @var string $Code */
    public $Code;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "Code" => $request["Code"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
