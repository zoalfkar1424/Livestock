<?php


namespace App\Modules\Movement\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateMovementDTO extends DataTransferObject
{

    /** @var integer $Animal */
    public $Animal;


/** @var integer $IMovement */
    public $IMovement;


/** @var string $Date */
    public $Date;


/** @var integer $EntryPoint */
    public $EntryPoint;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var string $Notes */
    public $Notes;




    public static function fromRequest($request, $Movement)
    {
        return new self([
            "Animal" => isset($request["Animal"]) ? $request["Animal"] : $Movement->Animal,
            "IMovement" => isset($request["IMovement"]) ? $request["IMovement"] : $Movement->IMovement,
            "Date" => isset($request["Date"]) ? $request["Date"] : $Movement->Date,
            "EntryPoint" => isset($request["EntryPoint"]) ? $request["EntryPoint"] : $Movement->EntryPoint,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Movement->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Movement->UpdateUser,
            "Notes" => isset($request["Notes"]) ? $request["Notes"] : $Movement->Notes,

        ]);
    }
}
