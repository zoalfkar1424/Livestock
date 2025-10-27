<?php


namespace App\Modules\IVaccinationBatch\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreIVaccinationBatchDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "IVaccination" => $request["IVaccination"],
            "BatchNum" => $request["BatchNum"],
            "BatchCode" => $request["BatchCode"],
            "ProductionDate" => $request["ProductionDate"],
            "ExpirationDate" => $request["ExpirationDate"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],

        ]);
    }
}
