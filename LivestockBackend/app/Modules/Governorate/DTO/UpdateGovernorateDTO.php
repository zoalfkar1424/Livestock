<?php


namespace App\Modules\Governorate\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateGovernorateDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var string $Code */
    public $Code;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $Governorate)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $Governorate->Name,
            "Code" => isset($request["Code"]) ? $request["Code"] : $Governorate->Code,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Governorate->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Governorate->UpdateUser,

        ]);
    }
}
