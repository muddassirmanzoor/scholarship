<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BudgetRequest extends FormRequest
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
            'budgets' => 'required|array|min:1',
            'budgets.*.cost_category_id' => 'required|exists:cost_categories,id',
            'budgets.*.planned_amount' => 'required|numeric|min:0.01',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'budgets.required' => 'Budget information is required.',
            'budgets.array' => 'Budget must be provided as an array.',
            'budgets.min' => 'At least one budget category must be specified.',
            'budgets.*.cost_category_id.required' => 'Cost category is required for each budget.',
            'budgets.*.cost_category_id.exists' => 'Selected cost category does not exist.',
            'budgets.*.planned_amount.required' => 'Planned amount is required for each budget.',
            'budgets.*.planned_amount.numeric' => 'Planned amount must be a number.',
            'budgets.*.planned_amount.min' => 'Planned amount must be greater than 0.',
        ];
    }
} 