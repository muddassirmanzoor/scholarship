<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisbursementScheduleRequest extends FormRequest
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
            'schedules' => 'required|array|min:1',
            'schedules.*.cost_category_id' => 'required|exists:cost_categories,id',
            'schedules.*.scheduled_amount' => 'required|numeric|min:0.01',
            'schedules.*.scheduled_date' => 'required|date|after:today',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'schedules.required' => 'Disbursement schedule information is required.',
            'schedules.array' => 'Schedule must be provided as an array.',
            'schedules.min' => 'At least one schedule must be specified.',
            'schedules.*.cost_category_id.required' => 'Cost category is required for each schedule.',
            'schedules.*.cost_category_id.exists' => 'Selected cost category does not exist.',
            'schedules.*.scheduled_amount.required' => 'Scheduled amount is required for each schedule.',
            'schedules.*.scheduled_amount.numeric' => 'Scheduled amount must be a number.',
            'schedules.*.scheduled_amount.min' => 'Scheduled amount must be greater than 0.',
            'schedules.*.scheduled_date.required' => 'Scheduled date is required for each schedule.',
            'schedules.*.scheduled_date.date' => 'Scheduled date must be a valid date.',
            'schedules.*.scheduled_date.after' => 'Scheduled date must be in the future.',
        ];
    }
} 