<?php


namespace App\Modules\AnimalType\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreAnimalTypeDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "NameOfMale" => $request["NameOfMale"],
            "NameOfFemale" => $request["NameOfFemale"],
            "NameOfProgeny" => $request["NameOfProgeny"],
            "NameOfGroup" => $request["NameOfGroup"],
            "MinPregnancyPeriod" => $request["MinPregnancyPeriod"],
            "DefaultMaleBirthWeight" => $request["DefaultMaleBirthWeight"],
            "DefaultFemaleBirthWeight" => $request["DefaultFemaleBirthWeight"],
            "DefaultPregnancyTestPeriod" => $request["DefaultPregnancyTestPeriod"],
            "DefaultProductionPeriod" => $request["DefaultProductionPeriod"],
            "DefaultProductionStartPeriod" => $request["DefaultProductionStartPeriod"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "MaxPregnancyPeriod" => $request["MaxPregnancyPeriod"],

        ]);
    }
}
