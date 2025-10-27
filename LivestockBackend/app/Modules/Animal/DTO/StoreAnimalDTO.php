<?php


namespace App\Modules\Animal\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreAnimalDTO extends DataTransferObject
{
    /** @var string $Number */
    public $Number;


/** @var integer $FemaleParentNumType */
    public $FemaleParentNumType;


/** @var string $MaleParentNum */
    public $MaleParentNum;


/** @var string $FemaleParentNum */
    public $FemaleParentNum;


/** @var integer $Breed */
    public $Breed;


/** @var integer $Gender */
    public $Gender;


/** @var string $NumDate */
    public $NumDate;


/** @var string $BirthDate */
    public $BirthDate;


/** @var integer $Employee */
    public $Employee;


/** @var string $DeathDate */
    public $DeathDate;


/** @var integer $DeathReason */
    public $DeathReason;


/** @var integer $Raiser */
    public $Raiser;


/** @var string $CardNum */
    public $CardNum;


/** @var integer $Color */
    public $Color;


/** @var string $MaleParentName */
    public $MaleParentName;


/** @var string $ProductionEndDate */
    public $ProductionEndDate;


/** @var string $Notes */
    public $Notes;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request)
    {
        return new self([
            "Number" => $request["Number"],
            "FemaleParentNumType" => $request["FemaleParentNumType"],
            "MaleParentNum" => $request["MaleParentNum"],
            "FemaleParentNum" => $request["FemaleParentNum"],
            "Breed" => $request["Breed"],
            "Gender" => $request["Gender"],
            "NumDate" => $request["NumDate"],
            "BirthDate" => $request["BirthDate"],
            "Employee" => $request["Employee"],
            "DeathDate" => $request["DeathDate"],
            "DeathReason" => $request["DeathReason"],
            "Raiser" => $request["Raiser"],
            "CardNum" => $request["CardNum"],
            "Color" => $request["Color"],
            "MaleParentName" => $request["MaleParentName"],
            "ProductionEndDate" => $request["ProductionEndDate"],
            "Notes" => $request["Notes"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
