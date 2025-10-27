<?php


namespace App\Modules\Breed\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateBreedDTO extends DataTransferObject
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




    public static function fromRequest($request, $Breed)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $Breed->Name,
            "IAnimal" => isset($request["IAnimal"]) ? $request["IAnimal"] : $Breed->IAnimal,
            "Description" => isset($request["Description"]) ? $request["Description"] : $Breed->Description,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Breed->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Breed->UpdateUser,
            "MinMaleBreedingAge" => isset($request["MinMaleBreedingAge"]) ? $request["MinMaleBreedingAge"] : $Breed->MinMaleBreedingAge,
            "MinFemaleBreedingAge" => isset($request["MinFemaleBreedingAge"]) ? $request["MinFemaleBreedingAge"] : $Breed->MinFemaleBreedingAge,

        ]);
    }
}
