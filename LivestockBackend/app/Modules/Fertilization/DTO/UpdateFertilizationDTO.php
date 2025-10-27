<?php


namespace App\Modules\Fertilization\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateFertilizationDTO extends DataTransferObject
{

    /** @var integer $Animal */
    public $Animal;


/** @var integer $FertilizationType */
    public $FertilizationType;


/** @var string $FertilizationDate */
    public $FertilizationDate;


/** @var string $MaleParent */
    public $MaleParent;


/** @var integer $FertilizationEmployee */
    public $FertilizationEmployee;


/** @var string $SupposedPregnancyTestDate */
    public $SupposedPregnancyTestDate;


/** @var string $ActualPregnancyTestDate */
    public $ActualPregnancyTestDate;


/** @var integer $PregnancyTestEmployee */
    public $PregnancyTestEmployee;


/** @var bool $PregnancyTestResult */
    public $PregnancyTestResult;


/** @var integer $EntryPoint */
    public $EntryPoint;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var string $MaleParentName */
    public $MaleParentName;




    public static function fromRequest($request, $Fertilization)
    {
        return new self([
            "Animal" => isset($request["Animal"]) ? $request["Animal"] : $Fertilization->Animal,
            "FertilizationType" => isset($request["FertilizationType"]) ? $request["FertilizationType"] : $Fertilization->FertilizationType,
            "FertilizationDate" => isset($request["FertilizationDate"]) ? $request["FertilizationDate"] : $Fertilization->FertilizationDate,
            "MaleParent" => isset($request["MaleParent"]) ? $request["MaleParent"] : $Fertilization->MaleParent,
            "FertilizationEmployee" => isset($request["FertilizationEmployee"]) ? $request["FertilizationEmployee"] : $Fertilization->FertilizationEmployee,
            "SupposedPregnancyTestDate" => isset($request["SupposedPregnancyTestDate"]) ? $request["SupposedPregnancyTestDate"] : $Fertilization->SupposedPregnancyTestDate,
            "ActualPregnancyTestDate" => isset($request["ActualPregnancyTestDate"]) ? $request["ActualPregnancyTestDate"] : $Fertilization->ActualPregnancyTestDate,
            "PregnancyTestEmployee" => isset($request["PregnancyTestEmployee"]) ? $request["PregnancyTestEmployee"] : $Fertilization->PregnancyTestEmployee,
            "PregnancyTestResult" => isset($request["PregnancyTestResult"]) ? $request["PregnancyTestResult"] : $Fertilization->PregnancyTestResult,
            "EntryPoint" => isset($request["EntryPoint"]) ? $request["EntryPoint"] : $Fertilization->EntryPoint,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Fertilization->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Fertilization->UpdateUser,
            "MaleParentName" => isset($request["MaleParentName"]) ? $request["MaleParentName"] : $Fertilization->MaleParentName,

        ]);
    }
}
