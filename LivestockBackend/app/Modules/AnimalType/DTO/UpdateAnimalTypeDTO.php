<?php


namespace App\Modules\AnimalType\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateAnimalTypeDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var string $NameOfMale */
    public $NameOfMale;


/** @var string $NameOfFemale */
    public $NameOfFemale;


/** @var string $NameOfProgeny */
    public $NameOfProgeny;


/** @var string $NameOfGroup */
    public $NameOfGroup;


/** @var integer $MinPregnancyPeriod */
    public $MinPregnancyPeriod;


/** @var integer $DefaultMaleBirthWeight */
    public $DefaultMaleBirthWeight;


/** @var integer $DefaultFemaleBirthWeight */
    public $DefaultFemaleBirthWeight;


/** @var integer $DefaultPregnancyTestPeriod */
    public $DefaultPregnancyTestPeriod;


/** @var integer $DefaultProductionPeriod */
    public $DefaultProductionPeriod;


/** @var integer $DefaultProductionStartPeriod */
    public $DefaultProductionStartPeriod;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var integer $MaxPregnancyPeriod */
    public $MaxPregnancyPeriod;




    public static function fromRequest($request, $AnimalType)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $AnimalType->Name,
            "NameOfMale" => isset($request["NameOfMale"]) ? $request["NameOfMale"] : $AnimalType->NameOfMale,
            "NameOfFemale" => isset($request["NameOfFemale"]) ? $request["NameOfFemale"] : $AnimalType->NameOfFemale,
            "NameOfProgeny" => isset($request["NameOfProgeny"]) ? $request["NameOfProgeny"] : $AnimalType->NameOfProgeny,
            "NameOfGroup" => isset($request["NameOfGroup"]) ? $request["NameOfGroup"] : $AnimalType->NameOfGroup,
            "MinPregnancyPeriod" => isset($request["MinPregnancyPeriod"]) ? $request["MinPregnancyPeriod"] : $AnimalType->MinPregnancyPeriod,
            "DefaultMaleBirthWeight" => isset($request["DefaultMaleBirthWeight"]) ? $request["DefaultMaleBirthWeight"] : $AnimalType->DefaultMaleBirthWeight,
            "DefaultFemaleBirthWeight" => isset($request["DefaultFemaleBirthWeight"]) ? $request["DefaultFemaleBirthWeight"] : $AnimalType->DefaultFemaleBirthWeight,
            "DefaultPregnancyTestPeriod" => isset($request["DefaultPregnancyTestPeriod"]) ? $request["DefaultPregnancyTestPeriod"] : $AnimalType->DefaultPregnancyTestPeriod,
            "DefaultProductionPeriod" => isset($request["DefaultProductionPeriod"]) ? $request["DefaultProductionPeriod"] : $AnimalType->DefaultProductionPeriod,
            "DefaultProductionStartPeriod" => isset($request["DefaultProductionStartPeriod"]) ? $request["DefaultProductionStartPeriod"] : $AnimalType->DefaultProductionStartPeriod,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $AnimalType->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $AnimalType->UpdateUser,
            "MaxPregnancyPeriod" => isset($request["MaxPregnancyPeriod"]) ? $request["MaxPregnancyPeriod"] : $AnimalType->MaxPregnancyPeriod,

        ]);
    }
}
