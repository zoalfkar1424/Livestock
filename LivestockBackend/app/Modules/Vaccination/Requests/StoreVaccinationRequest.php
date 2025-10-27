<?php

namespace App\Modules\Vaccination\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVaccinationRequest extends FormRequest
{

    /**
     * Determine if the Vaccination is authorized to make this request.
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
            'Animal' => ['required', 'integer'],
            'IVaccination' => ['required', 'integer'],
            'SupposedDate' => ['required', 'string'],
            'ActualDate' => ['required', 'string'],
            'IVaccinationBatch' => ['required', 'integer'],
            'Employee' => ['required', 'integer'],
            'EntryPoint' => ['required', 'integer'],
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
