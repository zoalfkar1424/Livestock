<?php


namespace App\Modules\Raiser\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreRaiserDTO extends DataTransferObject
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




    public static function fromRequest($request)
    {
        return new self([
            "FirstName" => $request["FirstName"],
            "LastName" => $request["LastName"],
            "FatherName" => $request["FatherName"],
            "Address" => $request["Address"],
            "Farm" => $request["Farm"],
            "Village" => $request["Village"],
            "Region" => $request["Region"],
            "Governorate" => $request["Governorate"],
            "Mobile1" => $request["Mobile1"],
            "Mobile2" => $request["Mobile2"],
            "Phone1" => $request["Phone1"],
            "Phone2" => $request["Phone2"],
            "WorkStatus" => $request["WorkStatus"],
            "CreateUser" => $request["CreateUser"],
            "UpdateUser" => $request["UpdateUser"],
            "NationalNum" => $request["NationalNum"],
            "IsMember" => $request["IsMember"],
            "MemberDate" => $request["MemberDate"],

        ]);
    }
}
