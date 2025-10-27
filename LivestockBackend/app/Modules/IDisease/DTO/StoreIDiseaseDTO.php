<?php


namespace App\Modules\IDisease\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreIDiseaseDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "Notes" => $request["Notes"],
            "DiseaseCategory" => $request["DiseaseCategory"],
            "MustWarning" => $request["MustWarning"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
