<?php


namespace App\Modules\Disease\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreDiseaseDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "IDisease" => $request["IDisease"],
            "Animal" => $request["Animal"],
            "InfectionDate" => $request["InfectionDate"],
            "DetectionDate" => $request["DetectionDate"],
            "Employee" => $request["Employee"],
            "Result" => $request["Result"],
            "EntryPoint" => $request["EntryPoint"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
