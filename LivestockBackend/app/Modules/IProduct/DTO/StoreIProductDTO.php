<?php


namespace App\Modules\IProduct\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreIProductDTO extends DataTransferObject
{
    /** @var string $Name */
    public $Name;


/** @var integer $Unit */
    public $Unit;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "Unit" => $request["Unit"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
