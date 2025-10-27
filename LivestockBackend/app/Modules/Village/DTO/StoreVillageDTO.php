<?php


namespace App\Modules\Village\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreVillageDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "Code" => $request["Code"],
            "Region" => $request["Region"],
            "Governorate" => $request["Governorate"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
