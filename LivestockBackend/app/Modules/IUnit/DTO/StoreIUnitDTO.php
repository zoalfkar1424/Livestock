<?php


namespace App\Modules\IUnit\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreIUnitDTO extends DataTransferObject
{
    /** @var string $Name */
    public $Name;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var string $CodeAr */
    public $CodeAr;


/** @var string $CodeEn */
    public $CodeEn;




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "CodeAr" => $request["CodeAr"],
            "CodeEn" => $request["CodeEn"],

        ]);
    }
}
