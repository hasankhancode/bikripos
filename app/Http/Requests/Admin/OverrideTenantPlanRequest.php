<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OverrideTenantPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'mode' => ['required', 'string', Rule::in(['extend_trial', 'assign_plan'])],
            'trial_days' => ['required_if:mode,extend_trial', 'nullable', 'integer', 'min:1', 'max:365'],
            'plan_id' => ['required_if:mode,assign_plan', 'nullable', 'integer', Rule::exists('plans', 'id')],
            'billing_cycle' => ['required_if:mode,assign_plan', 'nullable', 'string', Rule::in(['monthly', 'yearly'])],
        ];
    }
}
