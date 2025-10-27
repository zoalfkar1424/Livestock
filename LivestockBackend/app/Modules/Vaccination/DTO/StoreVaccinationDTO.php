<?php


namespace App\Modules\Vaccination\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreVaccinationDTO extends DataTransferObject
{
    /** @var integer $Animal */
    public $Animal;


/** @var integer $IVaccination */
    public $IVaccination;


/** @var string $SupposedDate */
    public $SupposedDate;


/** @var string $ActualDate */
    public $ActualDate;


/** @var integer $IVaccinationBatch */
    public $IVaccinationBatch;


/** @var integer $Employee */
    public $Employee;


/** @var integer $EntryPoint */
    public $EntryPoint;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request)
    {
        return new self([
            "Animal" => $request["Animal"],
            "IVaccination" => $request["IVaccination"],
            "SupposedDate" => $request["SupposedDate"],
            "ActualDate" => $request["ActualDate"],
            "IVaccinationBatch" => $request["IVaccinationBatch"],
            "Employee" => $request["Employee"],
            "EntryPoint" => $request["EntryPoint"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
