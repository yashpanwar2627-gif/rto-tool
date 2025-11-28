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
        $isSubmitting = $this->boolean('submit', false);

        // Base rules - always applied
        $rules = [
            // Basic Information
            'vehicle_rc' => [
                $isSubmitting ? 'required' : 'nullable',
                'string',
                'max:20',
                'regex:/^[A-Z]{2}[0-9]{2}[A-Z]{1,2}[0-9]{4}$/i',
                Rule::unique('vehicle_details', 'vehicle_rc')->ignore($applicationId, 'application_id'),
            ],
            'insurance_policy' => [$isSubmitting ? 'required' : 'nullable', 'string', 'max:50'],
            'insurance_expiry' => ['nullable', 'date', 'after:today'],
            'pucc_number' => [$isSubmitting ? 'required' : 'nullable', 'string', 'max:30'],
            'pucc_expiry' => ['nullable', 'date', 'after:today'],
            'aadhar_number' => [$isSubmitting ? 'required' : 'nullable', 'digits:12'],

            // Ownership Details
            'owner_name' => [$isSubmitting ? 'required' : 'nullable', 'string', 'max:100'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'co_owner_name' => ['nullable', 'string', 'max:100'],
            'mobile_number' => [$isSubmitting ? 'required' : 'nullable', 'digits:10'],
            'location' => [$isSubmitting ? 'required' : 'nullable', 'string', 'max:255'],

            // Vehicle Details
            'city' => [$isSubmitting ? 'required' : 'nullable', 'string', 'max:100'],
            'state' => [$isSubmitting ? 'required' : 'nullable', 'string', 'max:100'],
            'vehicle_number' => [$isSubmitting ? 'required' : 'nullable', 'string', 'max:20'],
            'chassis_number' => [
                $isSubmitting ? 'required' : 'nullable',
                'string',
                'regex:/^[A-Z0-9]{17}$/i',
            ],
            'engine_number' => [
                $isSubmitting ? 'required' : 'nullable',
                'string',
                'regex:/^[A-Z0-9]{6,20}$/i',
            ],
            'registration_form_number' => ['nullable', 'string', 'max:30'],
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
            'location' => 'Location',
            'city' => 'City',
            'state' => 'State',
            'vehicle_number' => 'Vehicle Number',
            'chassis_number' => 'Chassis Number',
            'engine_number' => 'Engine Number',
            'registration_form_number' => 'Registration Form Number',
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
