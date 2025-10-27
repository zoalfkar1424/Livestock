<?php


namespace App\Modules\Region\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateRegionDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var string $Code */
    public $Code;


/** @var integer $Governorate */
    public $Governorate;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $Region)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $Region->Name,
            "Code" => isset($request["Code"]) ? $request["Code"] : $Region->Code,
            "Governorate" => isset($request["Governorate"]) ? $request["Governorate"] : $Region->Governorate,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Region->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Region->UpdateUser,

        ]);
    }
}
