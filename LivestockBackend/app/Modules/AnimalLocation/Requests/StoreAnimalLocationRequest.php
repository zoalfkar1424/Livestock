<?php

namespace App\Modules\AnimalLocation\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnimalLocationRequest extends FormRequest
{

    /**
     * Determine if the AnimalLocation is authorized to make this request.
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
            'Governorate' => ['required', 'integer'],
            'Region' => ['required', 'integer'],
            'Village' => ['required', 'integer'],
            'Raiser' => ['required', 'integer'],
            'IncomingDate' => ['required', 'string'],
            'OutgoingDate' => ['required', 'string'],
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
