<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name'=>[
                'required',
            ],
            'email'=>[
                'required',
                'email'
            ],
            'password'=>[
                'required',
                'confirmed'
            ],
        ];
    }
    public function messages()
    {
        return [
            'name.required'=> 'name field is required',
            'email.required'=> 'email field is required ',
            'email.remil'=> 'email field must be email ',
            'password.required'=> 'password field is required',
            'password.confirmed'=> 'password_confirmation must be match with password'
        ] ;
    }
}