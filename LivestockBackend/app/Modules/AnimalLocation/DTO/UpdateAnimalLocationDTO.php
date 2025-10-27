<?php


namespace App\Modules\AnimalLocation\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateAnimalLocationDTO extends DataTransferObject
{

    /** @var integer $Animal */
    public $Animal;


/** @var integer $Governorate */
    public $Governorate;


/** @var integer $Region */
    public $Region;


/** @var integer $Village */
    public $Village;


/** @var integer $Raiser */
    public $Raiser;


/** @var string $IncomingDate */
    public $IncomingDate;


/** @var string $OutgoingDate */
    public $OutgoingDate;


/** @var integer $EntryPoint */
    public $EntryPoint;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $AnimalLocation)
    {
        return new self([
            "Animal" => isset($request["Animal"]) ? $request["Animal"] : $AnimalLocation->Animal,
            "Governorate" => isset($request["Governorate"]) ? $request["Governorate"] : $AnimalLocation->Governorate,
            "Region" => isset($request["Region"]) ? $request["Region"] : $AnimalLocation->Region,
            "Village" => isset($request["Village"]) ? $request["Village"] : $AnimalLocation->Village,
            "Raiser" => isset($request["Raiser"]) ? $request["Raiser"] : $AnimalLocation->Raiser,
            "IncomingDate" => isset($request["IncomingDate"]) ? $request["IncomingDate"] : $AnimalLocation->IncomingDate,
            "OutgoingDate" => isset($request["OutgoingDate"]) ? $request["OutgoingDate"] : $AnimalLocation->OutgoingDate,
            "EntryPoint" => isset($request["EntryPoint"]) ? $request["EntryPoint"] : $AnimalLocation->EntryPoint,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $AnimalLocation->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $AnimalLocation->UpdateUser,

        ]);
    }
}
