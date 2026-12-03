<?php

namespace App\Http\Requests\api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SalesManagementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'source_contract_uuid' => ['nullable', 'uuid'],
            'company' => ['required', 'array'],
            'company.uuid' => ['required', 'uuid'],
            'company.name' => ['required', 'string', 'max:255'],
            'company.location' => ['nullable', 'string', 'max:255'],
            'company.phone' => ['nullable', 'string', 'max:30'],

            'project.name' => ['required', 'string', 'max:255'],
            'project.description' => ['required', 'string', 'max:255'],
            'project.notes' => ['nullable', 'string', 'max:1000'],
            'project.type' => ['nullable', 'string', 'max:255'],

            'users' => ['required', 'array', 'list', 'min:1'],
            'users.*.uuid' => ['required', 'uuid', 'distinct'],
            'users.*.name' => ['required', 'string', 'max:255'],
            'users.*.email' => ['required', 'email', 'max:255'],
            'users.*.phone' => ['required', 'string', 'max:20'],

        ];
    }
}
