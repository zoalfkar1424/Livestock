<?php


namespace App\Modules\DiseaseCategory\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateDiseaseCategoryDTO extends DataTransferObject
{

    /** @var string $Name */
    public $Name;


/** @var string $Notes */
    public $Notes;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $DiseaseCategory)
    {
        return new self([
            "Name" => isset($request["Name"]) ? $request["Name"] : $DiseaseCategory->Name,
            "Notes" => isset($request["Notes"]) ? $request["Notes"] : $DiseaseCategory->Notes,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $DiseaseCategory->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $DiseaseCategory->UpdateUser,

        ]);
    }
}
