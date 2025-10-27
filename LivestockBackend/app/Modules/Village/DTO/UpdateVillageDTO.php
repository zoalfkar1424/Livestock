<?php


namespace App\Modules\Village\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateVillageDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var string $Code */
    public $Code;


/** @var integer $Region */
    public $Region;


/** @var integer $Governorate */
    public $Governorate;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $Village)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $Village->Name,
            "Code" => isset($request["Code"]) ? $request["Code"] : $Village->Code,
            "Region" => isset($request["Region"]) ? $request["Region"] : $Village->Region,
            "Governorate" => isset($request["Governorate"]) ? $request["Governorate"] : $Village->Governorate,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Village->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Village->UpdateUser,

        ]);
    }
}
