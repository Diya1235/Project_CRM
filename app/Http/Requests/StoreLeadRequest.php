<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
     public function rules(): array
    {
        return [

            'name' => 'required|string|max:255',

            'email' => 'required|email',

            'phone' => 'required|string|max:20',

            'company' => 'nullable|string|max:255',

            'source' => 'required|in:web,referral,cold_call,event,other',

            'expected_value' => 'required|numeric|min:0',

            'assigned_to' => 
            'nullable|exists:users,id'

        ];
    }


    public function messages(): array
    {
        return [

            'name.required' =>
            'Lead name is required',

            'email.email' =>
            'Enter a valid email',

            'source.in' =>
            'Invalid lead source',

            'expected_value.numeric' =>
            'Value must be a number'

        ];
    }

}
