<?php

namespace App\Modules\Fertilization\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFertilizationRequest extends FormRequest
{

    /**
     * Determine if the Fertilization is authorized to make this request.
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
            'FertilizationType' => ['required', 'integer'],
            'FertilizationDate' => ['required', 'string'],
            'MaleParent' => ['required', 'string'],
            'FertilizationEmployee' => ['required', 'integer'],
            'SupposedPregnancyTestDate' => ['required', 'string'],
            'ActualPregnancyTestDate' => ['required', 'string'],
            'PregnancyTestEmployee' => ['required', 'integer'],
            'PregnancyTestResult' => ['required', 'bool'],
            'EntryPoint' => ['required', 'integer'],
            'CreateUser' => ['required', 'integer'],
            'UpdateUser' => ['required', 'integer'],
            'MaleParentName' => ['required', 'string'],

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
