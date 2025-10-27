<?php


namespace App\Modules\IMovement\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateIMovementDTO extends DataTransferObject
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




    public static function fromRequest($request, $IMovement)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $IMovement->Name,
            "Description" => isset($request["Description"]) ? $request["Description"] : $IMovement->Description,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $IMovement->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $IMovement->UpdateUser,
            "IsMain" => isset($request["IsMain"]) ? $request["IsMain"] : $IMovement->IsMain,

        ]);
    }
}
