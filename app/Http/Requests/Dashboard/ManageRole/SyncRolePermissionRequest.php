<?php

namespace App\Http\Requests\Dashboard\ManageRole;

use Illuminate\Foundation\Http\FormRequest;

class SyncRolePermissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules.
     */
    public function rules(): array
    {
        return [
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => [
                'string',
                'distinct',
                'exists:permissions,uuid',
            ],
        ];
    }

    /**
     * Validation messages.
     */
    public function messages(): array
    {
        return [
            'permission_ids.array' => 'The permissions must be an array.',
            'permission_ids.*.string' => 'Each permission must be a valid ID.',
            'permission_ids.*.distinct' => 'Duplicate permissions are not allowed.',
            'permission_ids.*.exists' => 'One or more selected permissions do not exist.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'permission_ids' => $this->permission_ids ?? [],
        ]);
    }
}
