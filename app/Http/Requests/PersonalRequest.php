<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonalRequest extends FormRequest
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
        return [
            'name' => 'required',
            'email' => 'required|email|max:90|unique:personals',
            'username' => 'required|unique:personals',
            'role_as' => 'required',
            'mobile' => 'required|unique:personals',
            'password' => 'required|confirmed|min:4'
        ];
    }
}
