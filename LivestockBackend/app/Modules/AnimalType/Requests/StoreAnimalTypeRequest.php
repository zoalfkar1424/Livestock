<?php

namespace App\Modules\AnimalType\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnimalTypeRequest extends FormRequest
{

    /**
     * Determine if the AnimalType is authorized to make this request.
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
            'NameOfMale' => ['required', 'string'],
            'NameOfFemale' => ['required', 'string'],
            'NameOfProgeny' => ['required', 'string'],
            'NameOfGroup' => ['required', 'string'],
            'MinPregnancyPeriod' => ['required', 'integer'],
            'DefaultMaleBirthWeight' => ['required', 'integer'],
            'DefaultFemaleBirthWeight' => ['required', 'integer'],
            'DefaultPregnancyTestPeriod' => ['required', 'integer'],
            'DefaultProductionPeriod' => ['required', 'integer'],
            'DefaultProductionStartPeriod' => ['required', 'integer'],
            'CreateUser' => ['required', 'integer'],
            'UpdateUser' => ['required', 'integer'],
            'MaxPregnancyPeriod' => ['required', 'integer'],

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
