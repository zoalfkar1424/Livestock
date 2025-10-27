<?php

namespace App\Modules\IVaccinationBatch\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIVaccinationBatchRequest extends FormRequest
{

    /**
     * Determine if the IVaccinationBatch is authorized to make this request.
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
            'IVaccination' => ['required', 'integer'],
            'BatchNum' => ['required', 'integer'],
            'BatchCode' => ['required', 'string'],
            'ProductionDate' => ['required', 'string'],
            'ExpirationDate' => ['required', 'string'],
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
