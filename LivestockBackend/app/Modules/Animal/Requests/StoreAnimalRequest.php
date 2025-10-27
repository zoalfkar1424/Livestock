<?php

namespace App\Modules\Animal\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnimalRequest extends FormRequest
{

    /**
     * Determine if the Animal is authorized to make this request.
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
            'Number' => ['required', 'string'],
            'FemaleParentNumType' => ['required', 'integer'],
            'MaleParentNum' => ['required', 'string'],
            'FemaleParentNum' => ['required', 'string'],
            'Breed' => ['required', 'integer'],
            'Gender' => ['required', 'integer'],
            'NumDate' => ['required', 'string'],
            'BirthDate' => ['required', 'string'],
            'Employee' => ['required', 'integer'],
            'DeathDate' => ['required', 'string'],
            'DeathReason' => ['required', 'integer'],
            'Raiser' => ['required', 'integer'],
            'CardNum' => ['required', 'string'],
            'Color' => ['required', 'integer'],
            'MaleParentName' => ['required', 'string'],
            'ProductionEndDate' => ['required', 'string'],
            'Notes' => ['required', 'string'],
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
