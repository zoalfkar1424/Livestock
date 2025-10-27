<?php


namespace App\Modules\Raiser\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateRaiserDTO extends DataTransferObject
{

    /** @var string $FirstName */
    public $FirstName;


/** @var string $LastName */
    public $LastName;


/** @var string $FatherName */
    public $FatherName;


/** @var string $Address */
    public $Address;


/** @var integer $Farm */
    public $Farm;


/** @var integer $Village */
    public $Village;


/** @var integer $Region */
    public $Region;


/** @var integer $Governorate */
    public $Governorate;


/** @var string $Mobile1 */
    public $Mobile1;


/** @var string $Mobile2 */
    public $Mobile2;


/** @var string $Phone1 */
    public $Phone1;


/** @var string $Phone2 */
    public $Phone2;


/** @var string $WorkStatus */
    public $WorkStatus;


/** @var integer $CreateUser */
    public $CreateUser;


/** @var integer $UpdateUser */
    public $UpdateUser;


/** @var string $NationalNum */
    public $NationalNum;


/** @var bool $IsMember */
    public $IsMember;


/** @var string $MemberDate */
    public $MemberDate;




    public static function fromRequest($request, $Raiser)
    {
        return new self([
            "FirstName" => isset($request["FirstName"]) ? $request["FirstName"] : $Raiser->FirstName,
            "LastName" => isset($request["LastName"]) ? $request["LastName"] : $Raiser->LastName,
            "FatherName" => isset($request["FatherName"]) ? $request["FatherName"] : $Raiser->FatherName,
            "Address" => isset($request["Address"]) ? $request["Address"] : $Raiser->Address,
            "Farm" => isset($request["Farm"]) ? $request["Farm"] : $Raiser->Farm,
            "Village" => isset($request["Village"]) ? $request["Village"] : $Raiser->Village,
            "Region" => isset($request["Region"]) ? $request["Region"] : $Raiser->Region,
            "Governorate" => isset($request["Governorate"]) ? $request["Governorate"] : $Raiser->Governorate,
            "Mobile1" => isset($request["Mobile1"]) ? $request["Mobile1"] : $Raiser->Mobile1,
            "Mobile2" => isset($request["Mobile2"]) ? $request["Mobile2"] : $Raiser->Mobile2,
            "Phone1" => isset($request["Phone1"]) ? $request["Phone1"] : $Raiser->Phone1,
            "Phone2" => isset($request["Phone2"]) ? $request["Phone2"] : $Raiser->Phone2,
            "WorkStatus" => isset($request["WorkStatus"]) ? $request["WorkStatus"] : $Raiser->WorkStatus,
            "CreateUser" => isset($request["CreateUser"]) ? $request["CreateUser"] : $Raiser->CreateUser,
            "UpdateUser" => isset($request["UpdateUser"]) ? $request["UpdateUser"] : $Raiser->UpdateUser,
            "NationalNum" => isset($request["NationalNum"]) ? $request["NationalNum"] : $Raiser->NationalNum,
            "IsMember" => isset($request["IsMember"]) ? $request["IsMember"] : $Raiser->IsMember,
            "MemberDate" => isset($request["MemberDate"]) ? $request["MemberDate"] : $Raiser->MemberDate,

        ]);
    }
}
