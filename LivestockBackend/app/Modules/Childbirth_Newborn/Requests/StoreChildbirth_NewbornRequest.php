<?php

namespace App\Modules\Childbirth_Newborn\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChildbirth_NewbornRequest extends FormRequest
{

    /**
     * Determine if the Childbirth_Newborn is authorized to make this request.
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
            'ChildbirthId' => ['required', 'integer'],
            'AnimalId' => ['required', 'integer'],
            'Weight' => ['required', 'integer'],
            'Gender' => ['required', 'integer'],
            'NewbornStatus' => ['required', 'integer'],
            'Notes' => ['required', 'string'],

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
