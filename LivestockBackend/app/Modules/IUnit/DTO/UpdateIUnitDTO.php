<?php


namespace App\Modules\IUnit\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateIUnitDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var string $CodeAr */
    public $CodeAr;


/** @var string $CodeEn */
    public $CodeEn;




    public static function fromRequest($request, $IUnit)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $IUnit->Name,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $IUnit->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $IUnit->UpdateUser,
            "CodeAr" => isset($request["CodeAr"]) ? $request["CodeAr"] : $IUnit->CodeAr,
            "CodeEn" => isset($request["CodeEn"]) ? $request["CodeEn"] : $IUnit->CodeEn,

        ]);
    }
}
