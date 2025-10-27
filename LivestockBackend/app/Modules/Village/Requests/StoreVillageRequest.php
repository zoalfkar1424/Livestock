<?php

namespace App\Modules\Village\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVillageRequest extends FormRequest
{

    /**
     * Determine if the Village is authorized to make this request.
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
            'Code' => ['required', 'string'],
            'Region' => ['required', 'integer'],
            'Governorate' => ['required', 'integer'],
            'CreateUser' => ['required', 'integer'],
            'UpdateUser' => ['required', 'integer'],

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
