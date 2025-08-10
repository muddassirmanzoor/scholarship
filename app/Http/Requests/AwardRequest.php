<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AwardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'allocations' => 'required|array|min:1',
            'allocations.*.cost_category_id' => 'required|exists:cost_categories,id',
            'allocations.*.amount' => 'required|numeric|min:0.01',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'allocations.required' => 'At least one allocation is required.',
            'allocations.array' => 'Allocations must be an array.',
            'allocations.min' => 'At least one allocation is required.',
            'allocations.*.cost_category_id.required' => 'Cost category is required for each allocation.',
            'allocations.*.cost_category_id.exists' => 'Selected cost category does not exist.',
            'allocations.*.amount.required' => 'Amount is required for each allocation.',
            'allocations.*.amount.numeric' => 'Amount must be a number.',
            'allocations.*.amount.min' => 'Amount must be greater than 0.',
        ];
    }
} 