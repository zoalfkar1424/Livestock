<?php


namespace App\Modules\Fertilization\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreFertilizationDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "Animal" => $request["Animal"],
            "FertilizationType" => $request["FertilizationType"],
            "FertilizationDate" => $request["FertilizationDate"],
            "MaleParent" => $request["MaleParent"],
            "FertilizationEmployee" => $request["FertilizationEmployee"],
            "SupposedPregnancyTestDate" => $request["SupposedPregnancyTestDate"],
            "ActualPregnancyTestDate" => $request["ActualPregnancyTestDate"],
            "PregnancyTestEmployee" => $request["PregnancyTestEmployee"],
            "PregnancyTestResult" => $request["PregnancyTestResult"],
            "EntryPoint" => $request["EntryPoint"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "MaleParentName" => $request["MaleParentName"],

        ]);
    }
}
