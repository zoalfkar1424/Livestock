<?php

namespace App\Modules\Childbirth\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChildbirthRequest extends FormRequest
{

    /**
     * Determine if the Childbirth is authorized to make this request.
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
            'Fertilization' => ['required', 'integer'],
            'IChildbirth' => ['required', 'integer'],
            'ChildbirthDate' => ['required', 'string'],
            'SeasonNum' => ['required', 'integer'],
            'TwinsNum' => ['required', 'integer'],
            'Notes' => ['required', 'string'],
            'EntryPoint' => ['required', 'integer'],
            'CreateUser' => ['required', 'integer'],
            'UpdateUser' => ['required', 'integer'],
            'SupposedChildbirthDate' => ['required', 'string'],
            'ChildbirthEmployee' => ['required', 'integer'],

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
