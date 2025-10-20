<?php

namespace App\Http\Requests\admin;

use Illuminate\Foundation\Http\FormRequest;

class UserFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; /* MODFIED BY MOUAD*/
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
            $rules = [
                'firstname' => [
                    'required',
                    'min:2'
                ],
                'lastname' => [
                    'required',
                    'min:2'
                ],
                'email' => [
                    'required',
                    'min:2'
                ]
            ];
        return $rules;
    }
}
