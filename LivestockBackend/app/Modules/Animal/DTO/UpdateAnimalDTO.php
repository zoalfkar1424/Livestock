<?php


namespace App\Modules\Animal\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateAnimalDTO extends DataTransferObject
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




    public static function fromRequest($request, $Animal)
    {
        return new self([
            "Number" => isset($request["Number"]) ? $request["Number"] : $Animal->Number,
            "FemaleParentNumType" => isset($request["FemaleParentNumType"]) ? $request["FemaleParentNumType"] : $Animal->FemaleParentNumType,
            "MaleParentNum" => isset($request["MaleParentNum"]) ? $request["MaleParentNum"] : $Animal->MaleParentNum,
            "FemaleParentNum" => isset($request["FemaleParentNum"]) ? $request["FemaleParentNum"] : $Animal->FemaleParentNum,
            "Breed" => isset($request["Breed"]) ? $request["Breed"] : $Animal->Breed,
            "Gender" => isset($request["Gender"]) ? $request["Gender"] : $Animal->Gender,
            "NumDate" => isset($request["NumDate"]) ? $request["NumDate"] : $Animal->NumDate,
            "BirthDate" => isset($request["BirthDate"]) ? $request["BirthDate"] : $Animal->BirthDate,
            "Employee" => isset($request["Employee"]) ? $request["Employee"] : $Animal->Employee,
            "DeathDate" => isset($request["DeathDate"]) ? $request["DeathDate"] : $Animal->DeathDate,
            "DeathReason" => isset($request["DeathReason"]) ? $request["DeathReason"] : $Animal->DeathReason,
            "Raiser" => isset($request["Raiser"]) ? $request["Raiser"] : $Animal->Raiser,
            "CardNum" => isset($request["CardNum"]) ? $request["CardNum"] : $Animal->CardNum,
            "Color" => isset($request["Color"]) ? $request["Color"] : $Animal->Color,
            "MaleParentName" => isset($request["MaleParentName"]) ? $request["MaleParentName"] : $Animal->MaleParentName,
            "ProductionEndDate" => isset($request["ProductionEndDate"]) ? $request["ProductionEndDate"] : $Animal->ProductionEndDate,
            "Notes" => isset($request["Notes"]) ? $request["Notes"] : $Animal->Notes,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Animal->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Animal->UpdateUser,

        ]);
    }
}
