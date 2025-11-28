<?php

namespace App\Http\Requests;

use App\Models\ApplicationDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentUploadRequest extends FormRequest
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
        return [
            'file' => [
                'required',
                'file',
                'max:10240', // 10MB max (will be further validated by DocumentService)
                'mimes:jpeg,jpg,png,pdf',
            ],
            'category' => [
                'required',
                'string',
                Rule::in(ApplicationDocument::getCategories()),
            ],
            'label' => [
                'nullable',
                'string',
                Rule::in(ApplicationDocument::getVehiclePhotoLabels()),
                'required_if:category,' . ApplicationDocument::CATEGORY_VEHICLE_PHOTO,
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'Please select a file to upload.',
            'file.file' => 'The uploaded file is invalid.',
            'file.max' => 'File size must not exceed 10MB.',
            'file.mimes' => 'Only JPG, PNG, and PDF files are allowed.',
            'category.required' => 'Document category is required.',
            'category.in' => 'Invalid document category.',
            'label.in' => 'Invalid vehicle photo label.',
            'label.required_if' => 'Vehicle photo label (front, back, left_side, right_side) is required.',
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
            'file' => 'Document File',
            'category' => 'Document Category',
            'label' => 'Photo Label',
        ];
    }
}
