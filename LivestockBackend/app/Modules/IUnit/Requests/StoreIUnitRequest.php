<?php

namespace App\Modules\IUnit\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIUnitRequest extends FormRequest
{

    /**
     * Determine if the IUnit is authorized to make this request.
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
            'Name' => ['required', 'string'],
            'CreateUser' => ['required', 'integer'],
            'UpdateUser' => ['required', 'integer'],
            'CodeAr' => ['required', 'string'],
            'CodeEn' => ['required', 'string'],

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
