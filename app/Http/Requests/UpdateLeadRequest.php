<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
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
            //
         

            'name'=>'sometimes|string|max:255',

            'email'=>'sometimes|email',

            'phone'=>'sometimes|string|max:20',

            'company'=>'nullable|string|max:255',


            'source'=>
            'sometimes|in:web,referral,cold_call,event,other',


            'status'=>
            'sometimes|in:new,contacted,qualified,won,lost',


            'expected_value'=>
            'sometimes|numeric|min:0',


            'assigned_to'=>
            'nullable|exists:users,id'

        ];
    }
     public function messages(): array
    {
        return [

            'status.in'=>
            'Invalid lead status',

            'source.in'=>
            'Invalid source'

        ];
    }
}
