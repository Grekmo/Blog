<?php

namespace App\Http\Requests\admin;

use Illuminate\Foundation\Http\FormRequest;

class PostFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
        $rules=[
            'title' => [
                'required',
                'min:2',
                'max:20'
            ],
            'content' => [
                'required',
                'min:2'
            ],
            'status' => [
                'nullable'
            ],
            'category_id' => [
                'required',
            ],
            'image' => [
                'nullable', 'mimes:jpeg,jpg,png','max:5048'
            ]
        ];
        return $rules;
    }
}
