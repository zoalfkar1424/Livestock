<?php

namespace App\Modules\Breed\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBreedRequest extends FormRequest
{

    /**
     * Determine if the Breed is authorized to make this request.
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
            'Description' => ['required', 'string'],
            'CreateUser' => ['required', 'integer'],
            'UpdateUser' => ['required', 'integer'],
            'MinMaleBreedingAge' => ['required', 'integer'],
            'MinFemaleBreedingAge' => ['required', 'integer'],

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
