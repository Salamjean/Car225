<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddPassagerRequest extends FormRequest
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
            'person_sos' => 'nullable',
            'mobile_person_sos' => "nullable|max:10|min:10",
            "seats" => 'required|integer',
            'trip_id' => 'required|integer',
            'date_of_journey' => 'required',
        ];
    }
}
