<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReceiptRequest extends FormRequest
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
            'receipt_file' => 'sometimes|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
            'verification_status' => 'sometimes|in:verified,rejected',
            'rejection_reason' => 'required_if:verification_status,rejected|string|max:500',
        ];

        // For new receipts, require file
        if ($this->isMethod('POST')) {
            $rules['receipt_file'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:10240';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'receipt_file.required' => 'Receipt file is required.',
            'receipt_file.file' => 'Receipt must be a valid file.',
            'receipt_file.mimes' => 'Receipt must be a PDF, JPG, JPEG, or PNG file.',
            'receipt_file.max' => 'Receipt file size cannot exceed 10MB.',
            'verification_status.in' => 'Verification status must be verified or rejected.',
            'rejection_reason.required_if' => 'Rejection reason is required when rejecting a receipt.',
            'rejection_reason.max' => 'Rejection reason cannot exceed 500 characters.',
        ];
    }
} 