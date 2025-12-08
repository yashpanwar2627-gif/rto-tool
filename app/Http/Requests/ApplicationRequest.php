<?php

namespace App\Http\Requests;

use App\Models\VehicleDetail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationRequest extends FormRequest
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
        $applicationId = $this->route('application')?->id;

        // All fields are nullable - validation is relaxed for easier form submission
        $rules = [
            // Basic Information
            'vehicle_rc' => ['nullable', 'string', 'max:50'],
            'insurance_policy' => ['nullable', 'string', 'max:50'],
            'insurance_expiry' => ['nullable', 'date'],
            'pucc_number' => ['nullable', 'string', 'max:30'],
            'pucc_expiry' => ['nullable', 'date'],
            'aadhar_number' => ['nullable', 'string', 'max:12'],

            // Ownership Details
            'owner_name' => ['nullable', 'string', 'max:100'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'co_owner_name' => ['nullable', 'string', 'max:100'],
            'mobile_number' => ['nullable', 'string', 'max:10'],
            'email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],

            // Vehicle Details
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'vehicle_number' => ['nullable', 'string', 'max:20'],
            'chassis_number' => ['nullable', 'string', 'max:17'],
            'engine_number' => ['nullable', 'string', 'max:20'],
            'registration_form_number' => ['nullable', 'string', 'max:30'],
            'tax_receipt_number' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],

            // Document uploads
            'documents.*' => ['nullable', 'file', 'max:51200'], // 50MB max for videos
        ];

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
            'vehicle_rc.regex' => 'Vehicle RC must be in format: MH12AB1234 (2 letters, 2 digits, 1-2 letters, 4 digits)',
            'vehicle_rc.unique' => 'This Vehicle RC is already registered in the system.',
            'aadhar_number.digits' => 'Aadhar number must be exactly 12 digits.',
            'mobile_number.digits' => 'Mobile number must be exactly 10 digits.',
            'chassis_number.regex' => 'Chassis number must be exactly 17 alphanumeric characters.',
            'engine_number.regex' => 'Engine number must be 6-20 alphanumeric characters.',
            'insurance_expiry.after' => 'Insurance expiry date must be in the future.',
            'pucc_expiry.after' => 'PUCC expiry date must be in the future.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'vehicle_rc' => 'Vehicle RC',
            'insurance_policy' => 'Insurance Policy',
            'insurance_expiry' => 'Insurance Expiry Date',
            'pucc_number' => 'PUCC Number',
            'pucc_expiry' => 'PUCC Expiry Date',
            'aadhar_number' => 'Aadhar Number',
            'owner_name' => 'Owner Name',
            'driver_name' => 'Driver Name',
            'co_owner_name' => 'Co-owner Name',
            'mobile_number' => 'Mobile Number',
            'email' => 'Email',
            'location' => 'Location',
            'city' => 'City',
            'state' => 'State',
            'vehicle_number' => 'Vehicle Number',
            'chassis_number' => 'Chassis Number',
            'engine_number' => 'Engine Number',
            'registration_form_number' => 'Registered Phone No',
            'tax_receipt_number' => 'Tax Receipt Number',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Uppercase certain fields for consistency
        if ($this->has('vehicle_rc')) {
            $this->merge(['vehicle_rc' => strtoupper($this->vehicle_rc)]);
        }
        if ($this->has('chassis_number')) {
            $this->merge(['chassis_number' => strtoupper($this->chassis_number)]);
        }
        if ($this->has('engine_number')) {
            $this->merge(['engine_number' => strtoupper($this->engine_number)]);
        }
    }
}
