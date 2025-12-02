<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9]{10,15}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'state_id' => ['nullable', 'exists:states,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'pincode' => ['nullable', 'string', 'regex:/^[0-9]{6}$/'],
        ];

        // Make fields required for customers
        if (auth()->user()->isCustomer()) {
            $rules['phone'] = ['required', 'string', 'regex:/^[0-9]{10,15}$/'];
            $rules['address'] = ['required', 'string', 'max:500'];
            $rules['state_id'] = ['required', 'exists:states,id'];
            $rules['district_id'] = ['required', 'exists:districts,id'];
            $rules['pincode'] = ['required', 'string', 'regex:/^[0-9]{6}$/'];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid phone number (10-15 digits).',
            'address.required' => 'Please enter your address.',
            'address.max' => 'Address cannot exceed 500 characters.',
            'state_id.required' => 'Please select your state.',
            'state_id.exists' => 'Selected state is invalid.',
            'district_id.required' => 'Please select your district.',
            'district_id.exists' => 'Selected district is invalid.',
            'pincode.required' => 'Please enter your pin code.',
            'pincode.regex' => 'Please enter a valid 6-digit pin code.',
        ];
    }
}
