<?php


namespace App\Modules\DiseaseCategory\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreDiseaseCategoryDTO extends DataTransferObject
{
    /** @var string $Name */
    public $Name;


/** @var string $Notes */
    public $Notes;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request)
    {
        return new self([
            "Name" => $request["Name"],
            "Notes" => $request["Notes"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
