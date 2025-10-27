<?php


namespace App\Modules\Vaccination\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateVaccinationDTO extends DataTransferObject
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




    public static function fromRequest($request, $Vaccination)
    {
        return new self([
            "Animal" => isset($request["Animal"]) ? $request["Animal"] : $Vaccination->Animal,
            "IVaccination" => isset($request["IVaccination"]) ? $request["IVaccination"] : $Vaccination->IVaccination,
            "SupposedDate" => isset($request["SupposedDate"]) ? $request["SupposedDate"] : $Vaccination->SupposedDate,
            "ActualDate" => isset($request["ActualDate"]) ? $request["ActualDate"] : $Vaccination->ActualDate,
            "IVaccinationBatch" => isset($request["IVaccinationBatch"]) ? $request["IVaccinationBatch"] : $Vaccination->IVaccinationBatch,
            "Employee" => isset($request["Employee"]) ? $request["Employee"] : $Vaccination->Employee,
            "EntryPoint" => isset($request["EntryPoint"]) ? $request["EntryPoint"] : $Vaccination->EntryPoint,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Vaccination->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Vaccination->UpdateUser,

        ]);
    }
}
