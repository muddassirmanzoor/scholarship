<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CostCategoryRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255|unique:cost_categories,name',
            'description' => 'sometimes|string|max:1000',
            'is_active' => 'sometimes|boolean',
        ];

        // For new cost categories, require these fields
        if ($this->isMethod('POST')) {
            $rules['name'] = 'required|string|max:255|unique:cost_categories,name';
            $rules['description'] = 'sometimes|string|max:1000';
            $rules['is_active'] = 'sometimes|boolean';
        }

        // For updates, exclude current record from unique validation
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = 'sometimes|string|max:255|unique:cost_categories,name,' . $this->route('cost_category');
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Cost category name is required.',
            'name.max' => 'Cost category name cannot exceed 255 characters.',
            'name.unique' => 'This cost category name already exists.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'is_active.boolean' => 'Active status must be true or false.',
        ];
    }
} 