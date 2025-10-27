<?php


namespace App\Modules\IVaccination\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreIVaccinationDTO extends DataTransferObject
{
    /** @var string $Name */
    public $Name;


/** @var integer $IAnimal */
    public $IAnimal;


/** @var integer $Breed */
    public $Breed;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var integer $IDisease */
    public $IDisease;




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "IAnimal" => $request["IAnimal"],
            "Breed" => $request["Breed"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "IDisease" => $request["IDisease"],

        ]);
    }
}
