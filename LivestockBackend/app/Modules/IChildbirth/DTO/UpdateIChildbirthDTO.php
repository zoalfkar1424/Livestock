<?php


namespace App\Modules\IChildbirth\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateIChildbirthDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var string $Notes */
    public $Notes;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $IChildbirth)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $IChildbirth->Name,
            "Notes" => isset($request["Notes"]) ? $request["Notes"] : $IChildbirth->Notes,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $IChildbirth->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $IChildbirth->UpdateUser,

        ]);
    }
}
