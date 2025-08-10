<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email',
            'password' => 'sometimes|string|min:8|confirmed',
            'role' => 'sometimes|in:admin,student,reviewer',
            'status' => 'sometimes|in:active,inactive',
        ];

        // For new users, require these fields
        if ($this->isMethod('POST')) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|string|email|max:255|unique:users,email';
            $rules['password'] = 'required|string|min:8|confirmed';
            $rules['role'] = 'required|in:admin,student,reviewer';
        }

        // For updates, exclude current user from unique validation
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['email'] = 'sometimes|string|email|max:255|unique:users,email,' . $this->route('user');
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
            'email.max' => 'Email cannot exceed 255 characters.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'role.required' => 'Role is required.',
            'role.in' => 'Role must be admin, student, or reviewer.',
            'status.in' => 'Status must be active or inactive.',
        ];
    }
} 