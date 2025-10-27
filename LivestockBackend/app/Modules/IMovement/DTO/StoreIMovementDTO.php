<?php


namespace App\Modules\IMovement\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreIMovementDTO extends DataTransferObject
{
    /** @var string $Name */
    public $Name;


/** @var string $Description */
    public $Description;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var bool $IsMain */
    public $IsMain;




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "Description" => $request["Description"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "IsMain" => $request["IsMain"],

        ]);
    }
}
