<?php

namespace App\Modules\IVaccination\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIVaccinationRequest extends FormRequest
{

    /**
     * Determine if the IVaccination is authorized to make this request.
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
            'IAnimal' => ['required', 'integer'],
            'Breed' => ['required', 'integer'],
            'CreateUser' => ['required', 'integer'],
            'UpdateUser' => ['required', 'integer'],
            'IDisease' => ['required', 'integer'],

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
