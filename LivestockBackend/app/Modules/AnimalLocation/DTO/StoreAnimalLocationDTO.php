<?php


namespace App\Modules\AnimalLocation\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreAnimalLocationDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "Animal" => $request["Animal"],
            "Governorate" => $request["Governorate"],
            "Region" => $request["Region"],
            "Village" => $request["Village"],
            "Raiser" => $request["Raiser"],
            "IncomingDate" => $request["IncomingDate"],
            "OutgoingDate" => $request["OutgoingDate"],
            "EntryPoint" => $request["EntryPoint"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
