<?php


namespace App\Modules\IVaccinationBatch\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateIVaccinationBatchDTO extends DataTransferObject
{

    /** @var integer $IVaccination */
    public $IVaccination;


/** @var integer $BatchNum */
    public $BatchNum;


/** @var string $BatchCode */
    public $BatchCode;


/** @var string $ProductionDate */
    public $ProductionDate;


/** @var string $ExpirationDate */
    public $ExpirationDate;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;




    public static function fromRequest($request, $IVaccinationBatch)
    {
        return new self([
            "IVaccination" => isset($request["IVaccination"]) ? $request["IVaccination"] : $IVaccinationBatch->IVaccination,
            "BatchNum" => isset($request["BatchNum"]) ? $request["BatchNum"] : $IVaccinationBatch->BatchNum,
            "BatchCode" => isset($request["BatchCode"]) ? $request["BatchCode"] : $IVaccinationBatch->BatchCode,
            "ProductionDate" => isset($request["ProductionDate"]) ? $request["ProductionDate"] : $IVaccinationBatch->ProductionDate,
            "ExpirationDate" => isset($request["ExpirationDate"]) ? $request["ExpirationDate"] : $IVaccinationBatch->ExpirationDate,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $IVaccinationBatch->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $IVaccinationBatch->UpdateUser,

        ]);
    }
}
