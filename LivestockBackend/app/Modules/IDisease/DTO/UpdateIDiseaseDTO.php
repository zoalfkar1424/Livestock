<?php


namespace App\Modules\IDisease\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateIDiseaseDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var string $Notes */
    public $Notes;


/** @var integer $DiseaseCategory */
    public $DiseaseCategory;


/** @var bool $MustWarning */
    public $MustWarning;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $IDisease)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $IDisease->Name,
            "Notes" => isset($request["Notes"]) ? $request["Notes"] : $IDisease->Notes,
            "DiseaseCategory" => isset($request["DiseaseCategory"]) ? $request["DiseaseCategory"] : $IDisease->DiseaseCategory,
            "MustWarning" => isset($request["MustWarning"]) ? $request["MustWarning"] : $IDisease->MustWarning,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $IDisease->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $IDisease->UpdateUser,

        ]);
    }
}
