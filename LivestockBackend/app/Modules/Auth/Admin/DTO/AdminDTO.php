<?php


namespace App\Modules\Auth\Admin\DTO;

use App\Modules\Auth\RolePermission\Role\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\DataTransferObject\DataTransferObject;


class AdminDTO extends DataTransferObject
{

    /** @var string $name */
    public $name;

    /** @var string $email */
    public $email;

    /** @var string $password */
    public $password;

    /** @var string $phone */
    public $phone;

    /** @var array $role_ids */
    public $role_ids;

    /** @var int $provider_id */
    public $provider_id;

    /** @var int $phone_center_id */
    public $phone_center_id;

    public static function fromRequest($request)
    {
        return new self([
            'name' => $request['name'],
            'email' => $request['email'],
            'phone' => $request['phone'],
            'password' => Hash::make($request['password']),
            'role_ids' => Role::whereIn('id', $request['role_ids'])->get(),
            'provider_id' => $request['provider_id'],
            'phone_center_id' => $request['phone_center_id'],
        ]);
    }

    public static function fromRequestForUpdate($request, $user)
    {
        return new self([
            'name' => isset($request['name']) ? $request['name'] : $user->name,
            'email' => isset($request['email']) ? $request['email'] : $user->email,
            'phone' => isset($request['phone']) ? $request['phone'] : $user->phone,
            'password' => isset($request['password']) ? Hash::make($request['password']) : $user->password,
            'role_ids' => isset($request['role_ids']) ? Role::whereIn('id', $request['role_ids'])->get() : $user->roles->pluck('name'),
            'provider_id' => isset($request['provider_id']) ? $request['provider_id'] : $user->provider_id,
            'phone_center_id' => isset($request['phone_center_id']) ? $request['phone_center_id'] : $user->phone_center_id,
        ]);
    }
}
