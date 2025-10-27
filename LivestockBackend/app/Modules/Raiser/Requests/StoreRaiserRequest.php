<?php

namespace App\Modules\Raiser\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRaiserRequest extends FormRequest
{

    /**
     * Determine if the Raiser is authorized to make this request.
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
            'FirstName' => ['required', 'string'],
            'LastName' => ['required', 'string'],
            'FatherName' => ['required', 'string'],
            'Address' => ['required', 'string'],
            'Farm' => ['required', 'integer'],
            'Village' => ['required', 'integer'],
            'Region' => ['required', 'integer'],
            'Governorate' => ['required', 'integer'],
            'Mobile1' => ['required', 'string'],
            'Mobile2' => ['required', 'string'],
            'Phone1' => ['required', 'string'],
            'Phone2' => ['required', 'string'],
            'WorkStatus' => ['required', 'string'],
            'CreateUser' => ['required', 'integer'],
            'UpdateUser' => ['required', 'integer'],
            'NationalNum' => ['required', 'string'],
            'IsMember' => ['required', 'bool'],
            'MemberDate' => ['required', 'string'],

        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [];
    }
}
