<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScholarshipRequest extends FormRequest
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
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:1000',
            'deadline' => 'sometimes|date|after:today',
            'max_amount' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:active,inactive',
            'budgets' => 'sometimes|array',
            'budgets.*.cost_category_id' => 'required_with:budgets|exists:cost_categories,id',
            'budgets.*.planned_amount' => 'required_with:budgets|numeric|min:0',
        ];

        // For new scholarships, require these fields
        if ($this->isMethod('POST')) {
            $rules['title'] = 'required|string|max:255';
            $rules['description'] = 'required|string|max:1000';
            $rules['deadline'] = 'required|date|after:today';
            $rules['max_amount'] = 'required|numeric|min:0';
            $rules['status'] = 'required|in:active,inactive';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Scholarship title is required.',
            'title.max' => 'Scholarship title cannot exceed 255 characters.',
            'description.required' => 'Scholarship description is required.',
            'description.max' => 'Scholarship description cannot exceed 1000 characters.',
            'deadline.required' => 'Deadline is required.',
            'deadline.after' => 'Deadline must be in the future.',
            'max_amount.required' => 'Maximum amount is required.',
            'max_amount.numeric' => 'Maximum amount must be a number.',
            'max_amount.min' => 'Maximum amount must be at least 0.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be active or inactive.',
            'budgets.*.cost_category_id.required_with' => 'Cost category is required when setting budgets.',
            'budgets.*.cost_category_id.exists' => 'Selected cost category does not exist.',
            'budgets.*.planned_amount.required_with' => 'Planned amount is required when setting budgets.',
            'budgets.*.planned_amount.numeric' => 'Planned amount must be a number.',
            'budgets.*.planned_amount.min' => 'Planned amount must be at least 0.',
        ];
    }
} 