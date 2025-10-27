<?php


namespace App\Modules\Disease\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateDiseaseDTO extends DataTransferObject
{

    /** @var integer $IDisease */
    public $IDisease;


/** @var integer $Animal */
    public $Animal;


/** @var string $InfectionDate */
    public $InfectionDate;


/** @var string $DetectionDate */
    public $DetectionDate;


/** @var integer $Employee */
    public $Employee;


/** @var string $Result */
    public $Result;


/** @var integer $EntryPoint */
    public $EntryPoint;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $Disease)
    {
        return new self([
            "IDisease" => isset($request["IDisease"]) ? $request["IDisease"] : $Disease->IDisease,
            "Animal" => isset($request["Animal"]) ? $request["Animal"] : $Disease->Animal,
            "InfectionDate" => isset($request["InfectionDate"]) ? $request["InfectionDate"] : $Disease->InfectionDate,
            "DetectionDate" => isset($request["DetectionDate"]) ? $request["DetectionDate"] : $Disease->DetectionDate,
            "Employee" => isset($request["Employee"]) ? $request["Employee"] : $Disease->Employee,
            "Result" => isset($request["Result"]) ? $request["Result"] : $Disease->Result,
            "EntryPoint" => isset($request["EntryPoint"]) ? $request["EntryPoint"] : $Disease->EntryPoint,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Disease->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Disease->UpdateUser,

        ]);
    }
}
