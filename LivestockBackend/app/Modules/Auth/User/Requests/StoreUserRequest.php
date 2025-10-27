<?php

namespace App\Modules\Auth\User\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'fname' => ['required'],
//            'mname' => ['required'],
            'lname' => ['required'],
            'password' => ['required'],
            'phone' => ['required', 'unique:Users'],
//            'User_types' => ['required'],
            'image' => [],
            'email' => ['nullable', 'unique:Users'],
            'mobile' => ['required'],
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'phone.unique' => 'Number already exists',
            'email.unique' => 'Email already exists'
        ];
    }
}
