<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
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
            'type'=>
            'required|in:call,email,meeting,note',


            'body'=>
            'required|string',


            'occurred_at'=>
            'nullable|date'
        ];
    }
      public function messages(): array
    {
        return [

            'type.in'=>
            'Activity type must be call,email,meeting or note',

            'body.required'=>
            'Activity description is required'

        ];
    }
}
