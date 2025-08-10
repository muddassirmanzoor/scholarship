<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
        $rules = [
            'scholarship_id' => 'sometimes|exists:scholarships,id',
            'motivation' => 'sometimes|string|min:100|max:2000',
            'requested_amount' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:pending,approved,rejected,under_review',
            'notes' => 'sometimes|string|max:1000',
        ];

        // For new applications, require these fields
        if ($this->isMethod('POST')) {
            $rules['scholarship_id'] = 'required|exists:scholarships,id';
            $rules['motivation'] = 'required|string|min:100|max:2000';
            $rules['requested_amount'] = 'required|numeric|min:0';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'scholarship_id.required' => 'Please select a scholarship.',
            'scholarship_id.exists' => 'The selected scholarship does not exist.',
            'motivation.required' => 'Motivation statement is required.',
            'motivation.min' => 'Motivation statement must be at least 100 characters.',
            'motivation.max' => 'Motivation statement cannot exceed 2000 characters.',
            'requested_amount.required' => 'Requested amount is required.',
            'requested_amount.numeric' => 'Requested amount must be a number.',
            'requested_amount.min' => 'Requested amount must be at least 0.',
            'status.in' => 'Status must be pending, approved, rejected, or under_review.',
            'notes.max' => 'Notes cannot exceed 1000 characters.',
        ];
    }
} 