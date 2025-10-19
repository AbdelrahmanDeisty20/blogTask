<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostCreateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'The title field is required.',
            'title.string'   => 'The title must be a valid string.',
            'title.max'      => 'The title may not be greater than 255 characters.',

            'content.required' => 'The content field is required.',
            'content.string'   => 'The content must be a valid string.',
        ];
    }
}