<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::in(['ADMIN', 'PROJECT_MANAGER', 'TEAM_MEMBER']),
            ],
            'status' => [
                'sometimes',
                Rule::in(['ACTIVE', 'INACTIVE']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'password.confirmed' => 'The password confirmation does not match.',
            'role.in' => 'Invalid user role.',
            'status.in' => 'Invalid user status.',
        ];
    }
}