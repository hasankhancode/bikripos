<?php

namespace App\Http\Requests\Staff;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Support\PhoneNormalizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStaffRequest extends FormRequest
{
    use PasswordValidationRules, ProfileValidationRules;

    public function authorize(): bool
    {
        /** @var User|null $staff */
        $staff = $this->route('staff');

        return $staff !== null && ($this->user()?->can('update', $staff) ?? false);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('phone')) {
            $this->merge([
                'phone' => PhoneNormalizer::normalize((string) $this->input('phone')),
            ]);
        }

        if ($this->filled('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User $staff */
        $staff = $this->route('staff');
        $tenantId = $this->user()?->tenant_id;

        $allowedRoles = $staff->isOwner()
            ? ['owner']
            : ['manager', 'cashier', 'accountant'];

        return [
            'name' => $this->nameRules(),
            'email' => $this->emailRules($staff->id),
            'phone' => [
                'required',
                'string',
                'regex:/^\+8801[3-9]\d{8}$/',
                Rule::unique(User::class, 'phone')->ignore($staff->id),
            ],
            'role' => ['required', 'string', Rule::in($allowedRoles)],
            'default_branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')
                    ->where('tenant_id', $tenantId)
                    ->whereNull('deleted_at'),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number (e.g. 017XXXXXXXX).',
        ];
    }
}
