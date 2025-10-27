<?php

namespace App\Modules\Disease\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDiseaseRequest extends FormRequest
{

    /**
     * Determine if the Disease is authorized to make this request.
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
            'IDisease' => ['required', 'integer'],
            'Animal' => ['required', 'integer'],
            'InfectionDate' => ['required', 'string'],
            'DetectionDate' => ['required', 'string'],
            'Employee' => ['required', 'integer'],
            'Result' => ['required', 'string'],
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
