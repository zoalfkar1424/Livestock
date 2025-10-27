<?php


namespace App\Modules\Movement\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreMovementDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "Animal" => $request["Animal"],
            "IMovement" => $request["IMovement"],
            "Date" => $request["Date"],
            "EntryPoint" => $request["EntryPoint"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "Notes" => $request["Notes"],

        ]);
    }
}
