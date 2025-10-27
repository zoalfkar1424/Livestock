<?php


namespace App\Modules\IVaccination\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateIVaccinationDTO extends DataTransferObject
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




    public static function fromRequest($request, $IVaccination)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $IVaccination->Name,
            "IAnimal" => isset($request["IAnimal"]) ? $request["IAnimal"] : $IVaccination->IAnimal,
            "Breed" => isset($request["Breed"]) ? $request["Breed"] : $IVaccination->Breed,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $IVaccination->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $IVaccination->UpdateUser,
            "IDisease" => isset($request["IDisease"]) ? $request["IDisease"] : $IVaccination->IDisease,

        ]);
    }
}
