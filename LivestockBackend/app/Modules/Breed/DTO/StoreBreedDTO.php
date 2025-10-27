<?php


namespace App\Modules\Breed\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreBreedDTO extends DataTransferObject
{
    /** @var string $Name */
    public $Name;


/** @var integer $IAnimal */
    public $IAnimal;


/** @var string $Description */
    public $Description;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var integer $MinMaleBreedingAge */
    public $MinMaleBreedingAge;


/** @var integer $MinFemaleBreedingAge */
    public $MinFemaleBreedingAge;




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "IAnimal" => $request["IAnimal"],
            "Description" => $request["Description"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "MinMaleBreedingAge" => $request["MinMaleBreedingAge"],
            "MinFemaleBreedingAge" => $request["MinFemaleBreedingAge"],

        ]);
    }
}
