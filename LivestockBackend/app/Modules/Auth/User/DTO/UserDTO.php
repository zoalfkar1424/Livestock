<?php


namespace App\Modules\Auth\User\DTO;

use App\Helpers\Files;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Hash;
use Spatie\DataTransferObject\DataTransferObject;


class UserDTO extends DataTransferObject
{

    /** @var string $fname */
    public $fname;

    /** @var string $mname */
    public $mname;

    /** @var string $lname */
    public $lname;

    /** @var string $phone */
    public $phone;

    /** @var string $email */
    public $email;

    /** @var string $password */
    public $password;

    /** @var string $address */
    public $address;

    /** @var string $image */
    public $image;

    /** @var string $mobile */
    public $mobile;

    /** @var string $national_number */
    public $national_number;

    /** @var string $revision_key */
    public $revision_key;

    /** @var int $governorate_id */
    public $governorate_id;

    /** @var int $is_viewer */
    public $is_viewer;

    public static function fromRequest($request)
    {
        return new self(
            [
                'fname' => $request['fname'],
                'mname' => $request['mname'],
                'lname' => $request['lname'],
                'phone' => $request['phone'],
                'email' => $request['email'],
                'password' => Hash::make($request['password']),
                'address' => $request['address'],
                'image' => $request['image'] ?? 'storage/avatar.png',
                'mobile' => $request['mobile'],
                'national_number' => $request['national_number'],
                'governorate_id' => $request['governorate_id'],
                'is_viewer' => $request['is_viewer'],
                'revision_key' => Helper::generateKey(1),
            ]
        );
    }

    public static function fromRequestForUpdate($request, $data)
    {
        $increment = (int)explode('-', $data->revision_key)[0];
        $increment = $increment + 1;
        return new self(
            [
                'fname' => isset($request['fname']) ? $request['fname'] : $data->fname,
                'mname' => isset($request['mname']) ? $request['mname'] : $data->mname,
                'lname' => isset($request['lname']) ? $request['lname'] : $data->lname,
                'phone' => isset($request['phone']) ? $request['phone'] : $data->phone,
                'email' => isset($request['email']) ? $request['email'] : $data->email,
                'password' => isset($request['password']) && $request['password'] ? Hash::make($request['password']) : $data->password,
                'address' => isset($request['address']) ? $request['address'] : $data->address,
                'image' => isset($request['image']) ? $request['image'] : 'storage/avatar.png',
                'mobile' => isset($request['mobile']) ? $request['mobile'] : $data->mobile,
                'national_number' => isset($request['national_number']) ? $request['national_number'] : $data->national_number,
                'governorate_id' => isset($request['governorate_id']) ? $request['governorate_id'] : $data->governorate_id,
                'is_viewer' => isset($request['is_viewer']) ? $request['is_viewer'] : $data->is_viewer,
                'revision_key' => Helper::generateKey($increment),
            ]
        );
    }
}
